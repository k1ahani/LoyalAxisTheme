<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

/**
 * A cached, per-language terminology glossary: a map of already-approved
 * "{source term} => {translation}" pairs mined from the master .po.
 *
 * Why this exists: without it, the Claude CLI opens every translation run by
 * grepping the full master .po over and over to rediscover how common UI
 * terms (button labels, colours, field names, module names) were translated
 * before — the single biggest chunk of time and tokens in a run. That work
 * is deterministic and does not need a model: the master .po already *is* the
 * record of approved terminology. So we extract the short, term-like entries
 * once, cache them to "{po file}.glossary.json", and hand the relevant subset
 * to Claude up front. The model then reuses approved terms directly and only
 * falls back to grepping for anything genuinely new.
 *
 * The cache is reused across sessions and only rebuilt when the master .po is
 * newer than the cache file — i.e. after a batch is applied, the next run's
 * glossary automatically grows to include the freshly approved terms.
 */
final class TermGlossary
{
    /** Longest source string still considered a reusable "term". */
    private const MAX_TERM_LENGTH = 48;

    /** Most words a source string may have to still count as a "term". */
    private const MAX_TERM_WORDS = 6;

    /** Single words whose approved translation tells the model nothing useful. */
    private const FUNCTION_WORDS = [
        'about' => true, 'after' => true, 'all' => true, 'also' => true, 'an' => true, 'and' => true, 'any' => true,
        'are' => true, 'as' => true, 'at' => true, 'be' => true, 'before' => true, 'by' => true, 'can' => true,
        'do' => true, 'each' => true, 'for' => true, 'from' => true, 'has' => true, 'have' => true, 'here' => true,
        'if' => true, 'in' => true, 'into' => true, 'is' => true, 'it' => true, 'its' => true, 'me' => true,
        'more' => true, 'my' => true, 'no' => true, 'not' => true, 'now' => true, 'of' => true, 'on' => true,
        'one' => true, 'only' => true, 'or' => true, 'other' => true, 'our' => true, 'per' => true, 'than' => true,
        'that' => true, 'the' => true, 'then' => true, 'there' => true, 'this' => true, 'to' => true, 'up' => true,
        'via' => true, 'was' => true, 'we' => true, 'what' => true, 'when' => true, 'where' => true, 'which' => true,
        'who' => true, 'will' => true, 'with' => true, 'yes' => true, 'you' => true, 'your' => true,
    ];

    public function __construct(private readonly Config $config)
    {
    }

    public function cachePath(string $languageCode): string
    {
        return $this->config->poPath($languageCode) . '.glossary.json';
    }

    /**
     * Returns the full cached glossary for a language, rebuilding (and
     * re-saving) it from $master only when the cache is missing or older
     * than the master .po.
     *
     * @return array<string, string> source term => approved translation
     */
    public function forLanguage(string $languageCode, PoFile $master): array
    {
        $cachePath = $this->cachePath($languageCode);
        $poPath = $this->config->poPath($languageCode);

        if (is_file($cachePath) && is_file($poPath) && filemtime($cachePath) >= filemtime($poPath)) {
            $cached = $this->loadCache($cachePath);

            if ($cached !== null) {
                return $cached;
            }
        }

        $terms = $this->extract($master);
        $this->saveCache($cachePath, $terms);

        return $terms;
    }

    /**
     * Narrows a full glossary down to the terms that occur as a whole phrase
     * in the pending batch, so only relevant terms are spent on prompt
     * tokens. Multi-word phrases rank first, then the terms the batch uses
     * most; capped at $max. Terms in $exclude (e.g. the curated terminology,
     * sent separately) and bare function words are skipped.
     *
     * @param array<string, string> $glossary
     * @param PoEntry[]              $pendingEntries
     * @param string[]               $exclude
     * @return array<string, string>
     */
    public function selectRelevant(array $glossary, array $pendingEntries, int $max, array $exclude = []): array
    {
        if ($glossary === [] || $max <= 0) {
            return [];
        }

        $text = mb_strtolower(implode("\n", array_map(
            static fn (PoEntry $e) => $e->msgid . "\n" . ($e->msgidPlural ?? ''),
            $pendingEntries
        )));
        $batchWords = array_flip($this->words($text));
        $excluded = array_flip(array_map(static fn (string $t) => mb_strtolower(trim($t)), $exclude));
        $scored = [];

        foreach ($glossary as $source => $translation) {
            $needle = mb_strtolower(trim((string) $source));
            $words = $this->words($needle);

            if ($words === [] || isset($excluded[$needle]) || (count($words) === 1 && isset(self::FUNCTION_WORDS[$words[0]]))) {
                continue;
            }

            // Cheap word test first; the regex only runs when every word is in the batch.
            foreach ($words as $word) {
                if (!isset($batchWords[$word])) {
                    continue 2;
                }
            }

            $hits = preg_match_all('/(?<![\p{L}\p{N}])' . preg_quote($needle, '/') . '(?![\p{L}\p{N}])/u', $text);

            if ($hits > 0) {
                $scored[] = ['source' => (string) $source, 'translation' => $translation, 'words' => count($words), 'hits' => $hits];
            }
        }

        usort($scored, static function (array $a, array $b): int {
            return $b['words'] <=> $a['words'] ?: $b['hits'] <=> $a['hits'];
        });

        $selected = [];

        foreach (array_slice($scored, 0, $max) as $row) {
            $selected[$row['source']] = $row['translation'];
        }

        return $selected;
    }

    /**
     * Renders a glossary map as a block for injection into the prompt.
     *
     * @param array<string, string> $terms
     */
    public function format(array $terms): string
    {
        if ($terms === []) {
            return '(no cached glossary terms matched this batch — translate from scratch, '
                . 'following WordPress core conventions, and grep the reference .po where useful.)';
        }

        $lines = [];

        foreach ($terms as $source => $translation) {
            $lines[] = sprintf('"%s" => "%s"', $source, $translation);
        }

        return implode("\n", $lines);
    }

    /**
     * The term-like, approved entries of a .po (also used for translations
     * collected earlier in the same run, before they reach the master .po).
     *
     * @return array<string, string>
     */
    public function extract(PoFile $master): array
    {
        $terms = [];

        foreach ($master->entries() as $entry) {
            if (!$entry->isTranslated() || $entry->isFuzzy() || $entry->isPlural()) {
                continue;
            }

            $source = $entry->msgid;

            if (!$this->isTermLike($source)) {
                continue;
            }

            // First approved translation for a given source wins, keeping the
            // glossary stable across rebuilds.
            if (!isset($terms[$source])) {
                $terms[$source] = $entry->msgstr[0];
            }
        }

        return $terms;
    }

    private function isTermLike(string $source): bool
    {
        $source = trim($source);
        $length = strlen($source);

        if ($length === 0 || $length > self::MAX_TERM_LENGTH) {
            return false;
        }

        // Single-line UI labels only — no embedded newlines / paragraphs.
        if (str_contains($source, "\n")) {
            return false;
        }

        // Must contain actual letters (skip pure numbers/punctuation/symbols).
        if (!preg_match('/\p{L}/u', $source)) {
            return false;
        }

        // Skip strings carrying printf placeholders, HTML, or URLs — these are
        // templates, not stable reusable terms.
        if (preg_match('/%(\d+\$)?[a-zA-Z]/', $source) || preg_match('/<[^>]+>/', $source) || str_contains($source, '://')) {
            return false;
        }

        return count($this->words($source)) <= self::MAX_TERM_WORDS;
    }

    /**
     * Lowercased word tokens (letters/digits, 2+ chars) used for both the
     * term-length test and relevance matching.
     *
     * @return string[]
     */
    private function words(string $text): array
    {
        if (!preg_match_all('/\p{L}[\p{L}\p{N}]+/u', mb_strtolower($text), $matches)) {
            return [];
        }

        return $matches[0];
    }

    /**
     * @return array<string, string>|null
     */
    private function loadCache(string $path): ?array
    {
        $raw = file_get_contents($path);

        if ($raw === false) {
            return null;
        }

        $data = json_decode($raw, true);

        if (!is_array($data) || !isset($data['terms']) || !is_array($data['terms'])) {
            return null;
        }

        $terms = [];

        foreach ($data['terms'] as $source => $translation) {
            if (is_string($source) && is_string($translation)) {
                $terms[$source] = $translation;
            }
        }

        return $terms;
    }

    /**
     * @param array<string, string> $terms
     */
    private function saveCache(string $path, array $terms): void
    {
        $payload = [
            'generated' => date('c'),
            'count' => count($terms),
            'terms' => $terms,
        ];

        @file_put_contents(
            $path,
            (string) json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );
    }
}
