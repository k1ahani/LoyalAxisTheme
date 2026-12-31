<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

use LoyalAxis\I18nTranslator\Exceptions\TranslatorException;

/**
 * Pure-PHP compiler from the in-memory {@see PoFile} model to the binary
 * GNU MO format (no dependency on the `msgfmt`/gettext CLI, which isn't
 * reliably available on shared/Windows hosting).
 *
 * Follows the format documented at
 * https://www.gnu.org/software/gettext/manual/html_node/MO-Files.html:
 * a 28-byte header, two (length, offset) tables for the original and
 * translated strings, an (unused, size-0) hash table, then the raw
 * NUL-terminated string data.
 *
 * Fuzzy and untranslated entries are skipped, matching `msgfmt`'s default
 * behaviour — an unreviewed machine translation should not silently
 * replace the English fallback in production.
 */
final class MoCompiler
{
    private const MAGIC_LITTLE_ENDIAN = 0x950412de;

    public function __construct(private readonly Config $config)
    {
    }

    public function compileLanguage(string $languageCode): int
    {
        $poPath = $this->config->poPath($languageCode);

        if (!is_file($poPath)) {
            throw new TranslatorException("PO file not found: {$poPath}");
        }

        return $this->compile(PoFile::loadFromFile($poPath), $this->config->moPath($languageCode));
    }

    public function compile(PoFile $po, string $outputPath): int
    {
        $pairs = $this->collectPairs($po);
        usort($pairs, static fn (array $a, array $b): int => strcmp($a['original'], $b['original']));

        $count = count($pairs);
        $originalsTableOffset = 28;
        $translationsTableOffset = $originalsTableOffset + $count * 8;
        $hashTableOffset = $translationsTableOffset + $count * 8;
        $stringDataOffset = $hashTableOffset; // hash table size is 0

        $originalsBlob = '';
        $originalsIndex = [];

        foreach ($pairs as $pair) {
            $originalsIndex[] = [strlen($pair['original']), strlen($originalsBlob)];
            $originalsBlob .= $pair['original'] . "\0";
        }

        $translationsBlob = '';
        $translationsIndex = [];

        foreach ($pairs as $pair) {
            $translationsIndex[] = [strlen($pair['translation']), strlen($translationsBlob)];
            $translationsBlob .= $pair['translation'] . "\0";
        }

        $translationsDataOffset = $stringDataOffset + strlen($originalsBlob);

        $binary = pack(
            'V*',
            self::MAGIC_LITTLE_ENDIAN,
            0,
            $count,
            $originalsTableOffset,
            $translationsTableOffset,
            0,
            $hashTableOffset
        );

        foreach ($originalsIndex as [$length, $offset]) {
            $binary .= pack('VV', $length, $stringDataOffset + $offset);
        }

        foreach ($translationsIndex as [$length, $offset]) {
            $binary .= pack('VV', $length, $translationsDataOffset + $offset);
        }

        $binary .= $originalsBlob . $translationsBlob;

        $dir = dirname($outputPath);

        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new TranslatorException("Unable to create directory: {$dir}");
        }

        if (file_put_contents($outputPath, $binary) === false) {
            throw new TranslatorException("Unable to write file: {$outputPath}");
        }

        return $count;
    }

    /**
     * @return array<int, array{original: string, translation: string}>
     */
    private function collectPairs(PoFile $po): array
    {
        $pairs = [];
        $headerValue = '';

        foreach ($po->headers as $key => $value) {
            $headerValue .= "{$key}: {$value}\n";
        }

        if ($headerValue !== '') {
            $pairs[] = ['original' => '', 'translation' => $headerValue];
        }

        foreach ($po->entries() as $entry) {
            if ($entry->isFuzzy() || !$entry->isTranslated()) {
                continue;
            }

            $original = $entry->context !== null
                ? $entry->context . "\x04" . $entry->msgid
                : $entry->msgid;

            if ($entry->isPlural()) {
                $original .= "\0" . $entry->msgidPlural;
                $translation = implode("\0", $entry->msgstr);
            } else {
                $translation = $entry->msgstr[0] ?? '';
            }

            $pairs[] = ['original' => $original, 'translation' => $translation];
        }

        return $pairs;
    }
}
