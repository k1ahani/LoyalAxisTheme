<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

use LoyalAxis\I18nTranslator\Exceptions\TranslatorException;

/**
 * Reads the newline-separated list of target language codes.
 *
 * Blank lines and lines starting with "#" are ignored so the file can be
 * commented, e.g.:
 *
 *   fa_IR
 *   # ar        <- temporarily disabled
 *   de_DE
 */
final class LanguageLoader
{
    /**
     * @return string[] Ordered, de-duplicated list of language codes.
     */
    public function load(string $path): array
    {
        if (!is_file($path)) {
            throw new TranslatorException("Languages file not found: {$path}");
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        if ($lines === false) {
            throw new TranslatorException("Unable to read languages file: {$path}");
        }

        $codes = [];

        foreach ($lines as $lineNumber => $line) {
            $line = trim($line);

            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            // Allow trailing inline comments: "fa_IR # Persian"
            $line = trim((string) preg_replace('/\s+#.*$/', '', $line));

            if (!preg_match('/^[A-Za-z]{2,3}(_[A-Za-z0-9]{2,})?$/', $line)) {
                throw new TranslatorException(sprintf(
                    "Invalid language code '%s' on line %d of %s",
                    $line,
                    $lineNumber + 1,
                    $path
                ));
            }

            $codes[$line] = $line;
        }

        return array_values($codes);
    }
}
