<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

use LoyalAxis\I18nTranslator\Exceptions\TranslatorException;

/**
 * In-memory representation of a .po / .pot file: an ordered header block,
 * a set of {@see PoEntry} objects keyed by "context\x04msgid", and any
 * obsolete ("#~") blocks preserved verbatim so re-runs never silently
 * destroy history.
 */
final class PoFile
{
    /** @var array<string, string> Ordered key => value header pairs. */
    public array $headers = [];

    /** @var array<string, PoEntry> Keyed by PoEntry::key(). */
    private array $entries = [];

    /** @var string[] Raw "#~ ..." blocks, kept verbatim. */
    public array $obsoleteBlocks = [];

    public static function createEmpty(): self
    {
        return new self();
    }

    public static function loadFromFile(string $path): self
    {
        $content = file_get_contents($path);

        if ($content === false) {
            throw new TranslatorException("Unable to read file: {$path}");
        }

        return self::parse($content);
    }

    public static function parse(string $content): self
    {
        $content = str_replace(["\r\n", "\r"], "\n", $content);
        $lines = explode("\n", $content);

        $po = new self();
        $entries = [];
        $pending = self::freshPending();
        $obsoleteBuffer = [];

        $flush = function () use (&$pending, &$entries): void {
            if ($pending['msgid'] !== '' || $pending['context'] !== null || $pending['msgidPlural'] !== null || $pending['touched']) {
                $entry = new PoEntry();
                $entry->context = $pending['context'];
                $entry->msgid = $pending['msgid'];
                $entry->msgidPlural = $pending['msgidPlural'];
                $entry->msgstr = $pending['msgstr'] === [] ? [''] : $pending['msgstr'];
                $entry->references = $pending['references'];
                $entry->extractedComments = $pending['extractedComments'];
                $entry->translatorComments = $pending['translatorComments'];
                $entry->flags = $pending['flags'];
                $entries[] = $entry;
            }
            $pending = self::freshPending();
        };

        foreach ($lines as $line) {
            $trimmed = rtrim($line);

            if ($trimmed === '') {
                if ($obsoleteBuffer !== []) {
                    $po->obsoleteBlocks[] = implode("\n", $obsoleteBuffer);
                    $obsoleteBuffer = [];
                }
                $flush();
                continue;
            }

            $stripped = ltrim($trimmed);

            if (str_starts_with($stripped, '#~')) {
                $obsoleteBuffer[] = $trimmed;
                continue;
            }

            if ($obsoleteBuffer !== []) {
                // A non "#~" line ended an obsolete block without a blank separator.
                $po->obsoleteBlocks[] = implode("\n", $obsoleteBuffer);
                $obsoleteBuffer = [];
            }

            if (str_starts_with($stripped, '#:')) {
                $refs = preg_split('/\s+/', trim(substr($stripped, 2))) ?: [];
                $pending['references'] = array_merge($pending['references'], array_filter($refs, static fn ($r) => $r !== ''));
                $pending['touched'] = true;
                continue;
            }

            if (str_starts_with($stripped, '#.')) {
                $pending['extractedComments'][] = trim(substr($stripped, 2));
                $pending['touched'] = true;
                continue;
            }

            if (str_starts_with($stripped, '#,')) {
                foreach (explode(',', trim(substr($stripped, 2))) as $flag) {
                    $flag = trim($flag);
                    if ($flag !== '') {
                        $pending['flags'][] = $flag;
                    }
                }
                $pending['touched'] = true;
                continue;
            }

            if (str_starts_with($stripped, '#|')) {
                // Previous-msgid comment (kept only informally); not round-tripped.
                $pending['touched'] = true;
                continue;
            }

            if (str_starts_with($stripped, '#')) {
                $pending['translatorComments'][] = trim(substr($stripped, 1));
                $pending['touched'] = true;
                continue;
            }

            if (preg_match('/^msgctxt\s+(".*)$/s', $stripped, $m)) {
                $pending['context'] = self::unescape(self::extractQuoted($m[1]));
                $pending['last'] = 'context';
                $pending['touched'] = true;
                continue;
            }

            if (preg_match('/^msgid_plural\s+(".*)$/s', $stripped, $m)) {
                $pending['msgidPlural'] = self::unescape(self::extractQuoted($m[1]));
                $pending['last'] = 'plural';
                $pending['touched'] = true;
                continue;
            }

            if (preg_match('/^msgid\s+(".*)$/s', $stripped, $m)) {
                $pending['msgid'] = self::unescape(self::extractQuoted($m[1]));
                $pending['last'] = 'msgid';
                $pending['touched'] = true;
                continue;
            }

            if (preg_match('/^msgstr\[(\d+)]\s+(".*)$/s', $stripped, $m)) {
                $idx = (int) $m[1];
                $pending['msgstr'][$idx] = self::unescape(self::extractQuoted($m[2]));
                $pending['last'] = 'msgstr:' . $idx;
                $pending['touched'] = true;
                continue;
            }

            if (preg_match('/^msgstr\s+(".*)$/s', $stripped, $m)) {
                $pending['msgstr'][0] = self::unescape(self::extractQuoted($m[1]));
                $pending['last'] = 'msgstr:0';
                $pending['touched'] = true;
                continue;
            }

            if (str_starts_with($stripped, '"')) {
                $value = self::unescape(self::extractQuoted($stripped));

                switch (true) {
                    case $pending['last'] === 'context':
                        $pending['context'] .= $value;
                        break;
                    case $pending['last'] === 'msgid':
                        $pending['msgid'] .= $value;
                        break;
                    case $pending['last'] === 'plural':
                        $pending['msgidPlural'] .= $value;
                        break;
                    case str_starts_with((string) $pending['last'], 'msgstr:'):
                        $idx = (int) substr((string) $pending['last'], 7);
                        $pending['msgstr'][$idx] = ($pending['msgstr'][$idx] ?? '') . $value;
                        break;
                }
                continue;
            }

            // Unrecognized line: ignore rather than aborting the whole parse.
        }

        if ($obsoleteBuffer !== []) {
            $po->obsoleteBlocks[] = implode("\n", $obsoleteBuffer);
        }
        $flush();

        foreach ($entries as $i => $entry) {
            if ($entry->msgid === '' && $entry->context === null && $entry->msgidPlural === null) {
                $po->headers = self::parseHeaderBlock($entry->msgstr[0] ?? '');
                unset($entries[$i]);
                break;
            }
        }

        foreach ($entries as $entry) {
            $po->entries[$entry->key()] = $entry;
        }

        return $po;
    }

    /**
     * @return array<string, mixed>
     */
    private static function freshPending(): array
    {
        return [
            'context' => null,
            'msgid' => '',
            'msgidPlural' => null,
            'msgstr' => [],
            'references' => [],
            'extractedComments' => [],
            'translatorComments' => [],
            'flags' => [],
            'last' => null,
            'touched' => false,
        ];
    }

    private static function extractQuoted(string $s): string
    {
        $s = ltrim($s);

        if (!str_starts_with($s, '"')) {
            return '';
        }

        $len = strlen($s);
        $out = '';

        for ($i = 1; $i < $len; $i++) {
            $ch = $s[$i];

            if ($ch === '\\' && $i + 1 < $len) {
                $out .= $ch . $s[$i + 1];
                $i++;
                continue;
            }

            if ($ch === '"') {
                break;
            }

            $out .= $ch;
        }

        return $out;
    }

    private static function unescape(string $s): string
    {
        return strtr($s, [
            '\\n' => "\n",
            '\\t' => "\t",
            '\\r' => "\r",
            '\\"' => '"',
            '\\\\' => '\\',
        ]);
    }

    private static function escape(string $s): string
    {
        return strtr($s, [
            '\\' => '\\\\',
            '"' => '\\"',
            "\n" => '\\n',
            "\t" => '\\t',
            "\r" => '\\r',
        ]);
    }

    /**
     * @return array<string, string>
     */
    private static function parseHeaderBlock(string $block): array
    {
        $headers = [];

        foreach (explode("\n", $block) as $line) {
            if ($line === '') {
                continue;
            }

            $pos = strpos($line, ':');

            if ($pos === false) {
                continue;
            }

            $key = trim(substr($line, 0, $pos));
            $value = trim(substr($line, $pos + 1));
            $headers[$key] = $value;
        }

        return $headers;
    }

    // -----------------------------------------------------------------
    // Entry access
    // -----------------------------------------------------------------

    public function addEntry(PoEntry $entry): void
    {
        $this->entries[$entry->key()] = $entry;
    }

    public function getEntry(string $key): ?PoEntry
    {
        return $this->entries[$key] ?? null;
    }

    public function removeEntry(string $key): void
    {
        unset($this->entries[$key]);
    }

    /** @return PoEntry[] */
    public function entries(): array
    {
        return array_values($this->entries);
    }

    public function count(): int
    {
        return count($this->entries);
    }

    /**
     * Copies `msgstr`/fuzzy from each of $delta's entries into this file's
     * matching entry (by key), in place. References/comments/context stay
     * owned by this file — only translation state is ever copied in, so a
     * delta produced by Claude or a human-reviewed CSV can never rewrite
     * metadata it didn't produce. Returns how many entries went from
     * not-translated to translated as a result.
     */
    public function mergeTranslationsFrom(PoFile $delta): int
    {
        $translatedCount = 0;

        foreach ($delta->entries() as $updated) {
            $master = $this->getEntry($updated->key());

            if ($master === null) {
                continue;
            }

            $wasDone = $master->isTranslated() && !$master->isFuzzy();

            $master->msgstr = $updated->msgstr;
            $master->setFuzzy($updated->isFuzzy());

            if (!$wasDone && $master->isTranslated() && !$master->isFuzzy()) {
                $translatedCount++;
            }
        }

        return $translatedCount;
    }

    public function getHeader(string $key, ?string $default = null): ?string
    {
        return $this->headers[$key] ?? $default;
    }

    public function setHeader(string $key, string $value): void
    {
        $this->headers[$key] = $value;
    }

    // -----------------------------------------------------------------
    // Serialization
    // -----------------------------------------------------------------

    public function toString(int $wrapWidth = 76): string
    {
        $out = [];

        $out[] = 'msgid ""';
        $headerValue = '';
        foreach ($this->headers as $key => $value) {
            $headerValue .= "{$key}: {$value}\n";
        }
        foreach (self::formatField('msgstr', $headerValue, $wrapWidth) as $l) {
            $out[] = $l;
        }
        $out[] = '';

        $entries = $this->entries();
        usort($entries, static function (PoEntry $a, PoEntry $b): int {
            return strcmp($a->msgid . "\x04" . ($a->context ?? ''), $b->msgid . "\x04" . ($b->context ?? ''));
        });

        foreach ($entries as $entry) {
            foreach ($entry->translatorComments as $c) {
                $out[] = trim('# ' . $c);
            }
            foreach ($entry->extractedComments as $c) {
                $out[] = trim('#. ' . $c);
            }
            if ($entry->references !== []) {
                foreach (self::wrapReferences($entry->references, $wrapWidth) as $refLine) {
                    $out[] = '#: ' . $refLine;
                }
            }
            if ($entry->flags !== []) {
                $out[] = '#, ' . implode(', ', array_values(array_unique($entry->flags)));
            }
            if ($entry->context !== null) {
                foreach (self::formatField('msgctxt', $entry->context, $wrapWidth) as $l) {
                    $out[] = $l;
                }
            }
            foreach (self::formatField('msgid', $entry->msgid, $wrapWidth) as $l) {
                $out[] = $l;
            }

            if ($entry->isPlural()) {
                foreach (self::formatField('msgid_plural', (string) $entry->msgidPlural, $wrapWidth) as $l) {
                    $out[] = $l;
                }
                $count = max(count($entry->msgstr), 1);
                for ($i = 0; $i < $count; $i++) {
                    foreach (self::formatField("msgstr[{$i}]", $entry->msgstr[$i] ?? '', $wrapWidth) as $l) {
                        $out[] = $l;
                    }
                }
            } else {
                foreach (self::formatField('msgstr', $entry->msgstr[0] ?? '', $wrapWidth) as $l) {
                    $out[] = $l;
                }
            }

            $out[] = '';
        }

        foreach ($this->obsoleteBlocks as $block) {
            $out[] = $block;
            $out[] = '';
        }

        return rtrim(implode("\n", $out)) . "\n";
    }

    public function save(string $path): void
    {
        $dir = dirname($path);

        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new TranslatorException("Unable to create directory: {$dir}");
        }

        if (file_put_contents($path, $this->toString()) === false) {
            throw new TranslatorException("Unable to write file: {$path}");
        }
    }

    /**
     * @return string[]
     */
    private static function wrapReferences(array $refs, int $width): array
    {
        $lines = [];
        $current = '';

        foreach ($refs as $ref) {
            $candidate = $current === '' ? $ref : $current . ' ' . $ref;

            if (strlen($candidate) > $width && $current !== '') {
                $lines[] = $current;
                $current = $ref;
            } else {
                $current = $candidate;
            }
        }

        if ($current !== '') {
            $lines[] = $current;
        }

        return $lines ?: [''];
    }

    /**
     * @return string[]
     */
    private static function formatField(string $keyword, string $value, int $wrapWidth): array
    {
        if ($value === '') {
            return ["{$keyword} \"\""];
        }

        if (str_contains($value, "\n")) {
            $endsWithNewline = str_ends_with($value, "\n");
            $body = $endsWithNewline ? substr($value, 0, -1) : $value;
            $parts = explode("\n", $body);
            $lastIndex = count($parts) - 1;
            $lines = ["{$keyword} \"\""];

            foreach ($parts as $i => $part) {
                $needsNewline = $endsWithNewline || $i < $lastIndex;
                $segment = self::escape($part) . ($needsNewline ? '\\n' : '');
                $lines[] = '"' . $segment . '"';
            }

            return $lines;
        }

        $escapedFull = self::escape($value);

        if (strlen($escapedFull) + strlen($keyword) + 3 <= $wrapWidth) {
            return ["{$keyword} \"{$escapedFull}\""];
        }

        $lines = ["{$keyword} \"\""];
        $remaining = $value;

        while ($remaining !== '') {
            if (strlen($remaining) <= $wrapWidth) {
                $lines[] = '"' . self::escape($remaining) . '"';
                break;
            }

            $window = substr($remaining, 0, $wrapWidth + 1);
            $breakAt = strrpos($window, ' ');

            if ($breakAt === false || $breakAt === 0) {
                $breakAt = $wrapWidth;
            } else {
                $breakAt += 1;
            }

            $segment = substr($remaining, 0, $breakAt);
            $lines[] = '"' . self::escape($segment) . '"';
            $remaining = substr($remaining, $breakAt);
        }

        return $lines;
    }
}
