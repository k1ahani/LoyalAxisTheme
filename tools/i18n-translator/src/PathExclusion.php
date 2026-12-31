<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

/**
 * Matches a "file.php:123" source reference against a list of
 * language-specific exclusion patterns (plain substrings, e.g.
 * "/premium/" or "includes/plugins/accounting").
 */
final class PathExclusion
{
    /**
     * @param string[] $patterns
     */
    public static function matches(string $reference, array $patterns): bool
    {
        if ($patterns === []) {
            return false;
        }

        $lastColon = strrpos($reference, ':');
        $rawPath = $lastColon !== false ? substr($reference, 0, $lastColon) : $reference;
        $path = '/' . ltrim(strtolower(str_replace('\\', '/', $rawPath)), '/');

        foreach ($patterns as $pattern) {
            $needle = strtolower(str_replace('\\', '/', trim($pattern)));

            if ($needle === '') {
                continue;
            }

            if (!str_starts_with($needle, '/')) {
                $needle = '/' . $needle;
            }

            if (str_contains($path, $needle)) {
                return true;
            }
        }

        return false;
    }
}
