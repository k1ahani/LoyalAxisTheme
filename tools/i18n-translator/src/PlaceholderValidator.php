<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

/**
 * Sanity-checks that a translation preserved every printf-style
 * placeholder and HTML tag present in its source string. Used after
 * Claude edits a .po file to surface anything worth a human's attention
 * — it never blocks or auto-fixes, only reports.
 */
final class PlaceholderValidator
{
    /**
     * @return string[] Human-readable warnings; empty when everything matches.
     */
    public function check(PoEntry $entry): array
    {
        $warnings = [];

        $sources = [$entry->msgid];
        if ($entry->msgidPlural !== null) {
            $sources[] = $entry->msgidPlural;
        }

        foreach ($entry->msgstr as $index => $translation) {
            if (trim($translation) === '') {
                continue;
            }

            $source = $sources[$index] ?? $sources[0];

            $placeholderDiff = $this->diffTokens(
                $this->extractPlaceholders($source),
                $this->extractPlaceholders($translation)
            );

            if ($placeholderDiff !== []) {
                $warnings[] = sprintf(
                    'msgid "%s" -> msgstr[%d]: placeholder mismatch (%s)',
                    $this->truncate($entry->msgid),
                    $index,
                    implode(', ', $placeholderDiff)
                );
            }

            $tagDiff = $this->diffTokens(
                $this->extractHtmlTags($source),
                $this->extractHtmlTags($translation)
            );

            if ($tagDiff !== []) {
                $warnings[] = sprintf(
                    'msgid "%s" -> msgstr[%d]: HTML tag mismatch (%s)',
                    $this->truncate($entry->msgid),
                    $index,
                    implode(', ', $tagDiff)
                );
            }
        }

        return $warnings;
    }

    /**
     * @return string[]
     */
    private function extractPlaceholders(string $text): array
    {
        // %% is a literal percent sign, not a conversion ("50%% complete" is not "% c").
        $text = str_replace('%%', '', $text);

        // printf (%s, %1$d), i18next ({{name}}, $t(key)) and single-brace ({name}) placeholders.
        preg_match_all('/%(\d+\$)?[-+ 0\'#]*\d*(\.\d+)?[bcdeEfFgGosuxX]|\{\{[^{}]+\}\}|\$t\([^()]*\)|\{[A-Za-z_][A-Za-z0-9_]*\}/', $text, $matches);

        $tokens = $matches[0];
        sort($tokens);

        return $tokens;
    }

    /**
     * @return string[]
     */
    private function extractHtmlTags(string $text): array
    {
        // HTML tags plus the numbered component tags of react-i18next (<0>, </1>, <2/>).
        preg_match_all('/<\/?(?:[a-zA-Z][a-zA-Z0-9-]*|\d+(?=\/?>))/', $text, $matches);

        $tokens = array_map('strtolower', $matches[0]);
        sort($tokens);

        return $tokens;
    }

    /**
     * @param string[] $expected
     * @param string[] $actual
     * @return string[]
     */
    private function diffTokens(array $expected, array $actual): array
    {
        if ($expected === $actual) {
            return [];
        }

        $expectedCounts = array_count_values($expected);
        $actualCounts = array_count_values($actual);

        if ($expectedCounts === $actualCounts) {
            return [];
        }

        $notes = [];

        foreach ($expectedCounts as $token => $count) {
            $actualCount = $actualCounts[$token] ?? 0;
            if ($actualCount < $count) {
                $notes[] = "missing {$token}" . ($count > 1 ? " x{$count}" : '');
            }
        }

        foreach ($actualCounts as $token => $count) {
            $expectedCount = $expectedCounts[$token] ?? 0;
            if ($count > $expectedCount) {
                $notes[] = "unexpected {$token}";
            }
        }

        return $notes;
    }

    private function truncate(string $text, int $length = 50): string
    {
        $flat = trim(preg_replace('/\s+/', ' ', $text) ?? $text);

        return strlen($flat) > $length ? substr($flat, 0, $length - 1) . '…' : $flat;
    }
}
