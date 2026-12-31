<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

use LoyalAxis\I18nTranslator\Exceptions\TranslatorException;

/**
 * The project's curated terminology: product terms and module names that
 * must read the same in every module, PHP and React alike.
 *
 * `{terminology_dir}/terms.json` lists the English terms once for all
 * languages ("term" => "meaning", the meaning may be empty). Each language
 * has a `{lang}.json` with the approved translation of every term — a
 * string, or a list whose first item is the preferred form and the rest
 * accepted inflections (e.g. a plural). The language file is built by the
 * `terms` command: exact matches from the approved .po first, Claude (one
 * call) for the rest. It is a small file to review and commit.
 *
 * Unlike {@see TermGlossary} (mined from whatever the .po already holds),
 * these terms are binding: each batch gets the ones it contains, and every
 * returned translation is checked against them.
 */
final class Terminology
{
    /** @var array<string, string> */
    private array $patterns = [];

    public function __construct(private readonly Config $config)
    {
    }

    public function sourcePath(): string
    {
        return rtrim($this->config->terminologyDir(), '/\\') . '/terms.json';
    }

    public function languagePath(string $languageCode): string
    {
        return rtrim($this->config->terminologyDir(), '/\\') . '/' . $languageCode . '.json';
    }

    /**
     * @return array<string, string> English term => meaning ('' when obvious)
     */
    public function sourceTerms(): array
    {
        $data = $this->readJson($this->sourcePath());
        $terms = [];

        foreach ((array) ($data['terms'] ?? []) as $term => $note) {
            if (is_string($term) && trim($term) !== '') {
                $terms[$term] = is_string($note) ? $note : '';
            }
        }

        return $terms;
    }

    /**
     * @return array<string, string[]> English term => [preferred, accepted variants...]
     */
    public function forLanguage(string $languageCode): array
    {
        $data = $this->readJson($this->languagePath($languageCode));
        $terms = [];

        foreach ((array) ($data['terms'] ?? []) as $term => $value) {
            $forms = array_values(array_filter(
                array_map('strval', is_array($value) ? $value : [$value]),
                static fn (string $form) => trim($form) !== ''
            ));

            if (is_string($term) && $forms !== []) {
                $terms[$term] = $forms;
            }
        }

        return $terms;
    }

    /**
     * Source terms the language file does not translate yet.
     *
     * @return array<string, string> term => meaning
     */
    public function missing(string $languageCode): array
    {
        return array_diff_key($this->sourceTerms(), $this->forLanguage($languageCode));
    }

    /**
     * Translations of $terms that the master .po already approved as a
     * standalone string. Candidates are the translations of entries whose
     * msgid is the term itself (any letter case); the one found in most
     * translated entries that mention the term wins, so a single odd entry
     * does not decide. The translation of the plural ("Installments") is
     * kept as an accepted variant when it does not contain the singular.
     *
     * @param array<string, string> $terms
     * @return array<string, string[]>
     */
    public function seedFrom(PoFile $po, array $terms): array
    {
        $candidates = [];
        $approved = [];

        foreach ($po->entries() as $entry) {
            if ($entry->isPlural() || !$entry->isTranslated() || $entry->isFuzzy()) {
                continue;
            }

            $approved[] = ['text' => $this->prose($entry->msgid), 'translation' => mb_strtolower($entry->msgstr[0])];
            $candidates[mb_strtolower(trim($entry->msgid))][trim($entry->msgstr[0])] = true;
        }

        $seeded = [];

        foreach (array_keys($terms) as $term) {
            $lower = mb_strtolower($term);
            $plural = preg_match('/[^aeiou]y$/', $lower) ? substr($lower, 0, -1) . 'ies' : $lower . 's';
            $preferred = $this->mostUsed(array_keys($candidates[$lower] ?? []), $term, $approved);
            $pluralForm = $this->mostUsed(array_keys($candidates[$plural] ?? []), $term, $approved);

            if ($preferred === null) {
                continue;
            }

            // A plural that does not contain the singular (Arabic/Persian
            // broken plurals: قسط, اقساط) is an accepted variant.
            $seeded[$term] = $pluralForm !== null && !str_contains(mb_strtolower($pluralForm), mb_strtolower($preferred))
                ? [$preferred, $pluralForm]
                : [$preferred];
        }

        return $seeded;
    }

    /**
     * The option found in most translations of the entries that mention
     * $term (on a tie the shorter one), or null when even that one appears
     * in under 30% of them: an outlier is left for Claude to translate.
     *
     * @param array<int|string> $options
     * @param array<int, array{text: string, translation: string}> $entries prose and lowercased translation
     */
    private function mostUsed(array $options, string $term, array $entries): ?string
    {
        if ($options === []) {
            return null;
        }

        $votes = array_fill_keys(array_map('strval', $options), 0);
        $mentions = 0;

        foreach ($entries as $entry) {
            if (preg_match($this->pattern($term), $entry['text']) !== 1) {
                continue;
            }

            $mentions++;

            foreach ($votes as $option => $count) {
                if (str_contains($entry['translation'], mb_strtolower((string) $option))) {
                    $votes[$option] = $count + 1;
                }
            }
        }

        $ranked = $votes;
        uksort($ranked, static fn ($a, $b) => $votes[$b] <=> $votes[$a] ?: mb_strlen((string) $a) <=> mb_strlen((string) $b));
        $best = (string) array_key_first($ranked);

        return $mentions >= 5 && $votes[$best] < 0.3 * $mentions ? null : $best;
    }

    /**
     * The text without markup, placeholders and code-like tokens, none of
     * which counts as a use of a term ("{meeting_title}", role="tab").
     */
    private function prose(string $text): string
    {
        return (string) preg_replace(
            [
                '/<[^>]*>/',
                '/\{\{[^}]*\}\}|\{[^}]*\}|#\w+#/',
                '/%(?:\d+\$)?[-+ 0#]*\d*(?:\.\d+)?[a-zA-Z%]/',
                '/[^\s"\'<>()]*[_=\/\\\\][^\s"\'<>()]*/',
            ],
            ' ',
            $text
        );
    }

    /**
     * Adds $terms to the language file (existing translations win) and saves
     * it in the order of terms.json.
     *
     * @param array<string, string[]> $terms
     */
    public function save(string $languageCode, array $terms): void
    {
        $merged = $this->forLanguage($languageCode) + $terms;
        $ordered = [];

        foreach (array_keys($this->sourceTerms() + $merged) as $term) {
            if (isset($merged[$term])) {
                $ordered[$term] = count($merged[$term]) === 1 ? $merged[$term][0] : $merged[$term];
            }
        }

        $json = json_encode(
            ['language' => $languageCode, 'terms' => $ordered],
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );

        $path = $this->languagePath($languageCode);

        if (!is_dir(dirname($path)) && !mkdir(dirname($path), 0777, true) && !is_dir(dirname($path))) {
            throw new TranslatorException('Unable to create directory: ' . dirname($path));
        }

        if ($json === false || file_put_contents($path, $json . "\n") === false) {
            throw new TranslatorException("Unable to write file: {$path}");
        }
    }

    /**
     * The terms of $terms that occur in $text (all pending source strings of
     * a batch, joined).
     *
     * @param array<string, string[]> $terms
     * @return array<string, string[]>
     */
    public function occurringIn(array $terms, string $text): array
    {
        $text = $this->prose($text);

        return array_filter($terms, fn (string $term) => preg_match($this->pattern($term), $text) === 1, ARRAY_FILTER_USE_KEY);
    }

    /**
     * The terms the entry's English text contains whose approved translation
     * (or an accepted variant) is missing from the translation. A heuristic:
     * an inflected or reworded form is reported too.
     *
     * @param array<string, string[]> $terms
     * @return string[]
     */
    public function unusedIn(PoEntry $entry, array $terms): array
    {
        if (!$entry->isTranslated()) {
            return [];
        }

        $translation = mb_strtolower(implode("\n", $entry->msgstr));
        $unused = [];

        foreach ($this->occurringIn($terms, $entry->msgid . "\n" . ($entry->msgidPlural ?? '')) as $term => $forms) {
            if (!$this->containsAny($translation, $forms)) {
                $unused[] = $term;
            }
        }

        return $unused;
    }

    /**
     * Per term: how many translated entries contain it, and those whose
     * translation does not use the approved form.
     *
     * @param array<string, string[]> $terms
     * @return array<string, array{uses: int, mismatches: PoEntry[]}>
     */
    public function audit(PoFile $po, array $terms): array
    {
        $report = [];

        foreach ($terms as $term => $forms) {
            $report[$term] = ['uses' => 0, 'mismatches' => []];
        }

        foreach ($po->entries() as $entry) {
            if (!$entry->isTranslated() || $entry->isFuzzy()) {
                continue;
            }

            $translation = mb_strtolower(implode("\n", $entry->msgstr));

            foreach ($this->occurringIn($terms, $entry->msgid . "\n" . ($entry->msgidPlural ?? '')) as $term => $forms) {
                $report[$term]['uses']++;

                if (!$this->containsAny($translation, $forms)) {
                    $report[$term]['mismatches'][] = $entry;
                }
            }
        }

        return $report;
    }

    /**
     * Case-insensitive whole-word match of the term, with "-"/space/nothing
     * between its words and an optional English plural ending
     * ("Follow-up" also matches "follow ups", "Opportunity" "opportunities").
     */
    public function pattern(string $term): string
    {
        return $this->patterns[$term] ??= $this->buildPattern($term);
    }

    private function buildPattern(string $term): string
    {
        $words = preg_split('/[\s\-]+/', trim($term)) ?: [$term];
        $last = (string) array_pop($words);
        $lastPattern = preg_match('/[^aeiou]y$/i', $last)
            ? preg_quote(substr($last, 0, -1), '/') . '(?:y|ies)'
            : preg_quote($last, '/') . '(?:s|es)?';
        $prefix = implode('', array_map(static fn (string $w) => preg_quote($w, '/') . '[\s\-]?', $words));

        return '/(?<![\p{L}\p{N}])' . $prefix . $lastPattern . '(?![\p{L}\p{N}])/iu';
    }

    /**
     * @param string[] $forms
     */
    private function containsAny(string $lowercased, array $forms): bool
    {
        foreach ($forms as $form) {
            if (str_contains($lowercased, mb_strtolower($form))) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array<string, mixed>
     */
    private function readJson(string $path): array
    {
        if (!is_file($path)) {
            return [];
        }

        $data = json_decode((string) preg_replace('/^\xEF\xBB\xBF/', '', (string) file_get_contents($path)), true);

        if (!is_array($data)) {
            throw new TranslatorException("Invalid JSON in {$path}: " . json_last_error_msg());
        }

        return $data;
    }
}
