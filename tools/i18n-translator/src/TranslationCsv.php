<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

use LoyalAxis\I18nTranslator\Exceptions\TranslatorException;

/**
 * Human-review file format for both translation workflows (Claude-assisted
 * and fully manual): a UTF-8 CSV with one row per entry that needs a
 * translation decision, opened by a translator in Excel/Sheets/LibreOffice
 * rather than the terminal.
 *
 * One `translation` column per plural form the target language needs (see
 * {@see PluralForms::npluralsFor()}) — singular entries simply leave the
 * extra columns blank. Never touches the master .po directly: {@see export()}
 * reads from whatever entries the caller hands it (either the master .po's
 * pending entries, for the manual workflow, or Claude's freshly-translated
 * delta, for the AI-assisted one) and {@see import()} hands back a delta
 * {@see PoFile} for {@see PoFile::mergeTranslationsFrom()} to merge in by key.
 */
final class TranslationCsv
{
    private const UTF8_BOM = "\xEF\xBB\xBF";

    public function __construct(private readonly Config $config)
    {
    }

    public function reviewPath(string $languageCode): string
    {
        return $this->config->poPath($languageCode) . '.review.csv';
    }

    public function exists(string $languageCode): bool
    {
        return is_file($this->reviewPath($languageCode));
    }

    /**
     * @param PoEntry[] $entries
     */
    public function export(string $languageCode, array $entries): int
    {
        $path = $this->reviewPath($languageCode);
        $dir = dirname($path);

        if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
            throw new TranslatorException("Unable to create directory: {$dir}");
        }

        $handle = fopen($path, 'w');

        if ($handle === false) {
            throw new TranslatorException("Unable to write file: {$path}");
        }

        // BOM so Excel opens non-Latin scripts (Persian, Arabic, ...) as UTF-8
        // instead of guessing the system codepage.
        fwrite($handle, self::UTF8_BOM);

        $nplurals = max(1, PluralForms::npluralsFor($languageCode));
        fputcsv($handle, $this->header($nplurals));

        foreach ($entries as $entry) {
            $row = [
                (string) $entry->context,
                $entry->msgid,
                (string) $entry->msgidPlural,
                implode('; ', $entry->references),
            ];

            for ($i = 0; $i < $nplurals; $i++) {
                $row[] = $entry->msgstr[$i] ?? '';
            }

            fputcsv($handle, $row);
        }

        fclose($handle);

        return count($entries);
    }

    /**
     * Reads a reviewed CSV back into a delta {@see PoFile}, ready for
     * {@see PoFile::mergeTranslationsFrom()}. A row left blank by the
     * translator becomes a fuzzy/untranslated entry — i.e. still pending,
     * picked up again by the next `csv-export`/`translate` run — rather
     * than overwriting anything with an empty string.
     */
    public function import(string $languageCode): PoFile
    {
        $path = $this->reviewPath($languageCode);

        if (!is_file($path)) {
            throw new TranslatorException("Review CSV not found: {$path}");
        }

        $handle = fopen($path, 'r');

        if ($handle === false) {
            throw new TranslatorException("Unable to read file: {$path}");
        }

        if (fread($handle, strlen(self::UTF8_BOM)) !== self::UTF8_BOM) {
            rewind($handle);
        }

        $delta = PoFile::createEmpty();
        $header = fgetcsv($handle);

        if ($header === false || $header === null) {
            fclose($handle);

            return $delta;
        }

        $columns = array_flip($header);
        $translationColumns = $this->translationColumnIndexes($header);

        while (($row = fgetcsv($handle)) !== false) {
            if ($row === [null]) {
                continue;
            }

            $msgid = $row[$columns['msgid'] ?? -1] ?? '';

            if ($msgid === '') {
                continue;
            }

            $context = (string) ($row[$columns['msgctxt'] ?? -1] ?? '');
            $msgidPlural = (string) ($row[$columns['msgid_plural'] ?? -1] ?? '');

            $entry = PoEntry::fromSingular($msgid, $context !== '' ? $context : null);
            $entry->msgidPlural = $msgidPlural !== '' ? $msgidPlural : null;

            $msgstr = [];
            foreach ($translationColumns as $position => $columnIndex) {
                $msgstr[$position] = (string) ($row[$columnIndex] ?? '');
            }

            $entry->msgstr = $entry->isPlural() ? $msgstr : [$msgstr[0] ?? ''];
            $entry->setFuzzy(!$entry->isTranslated());

            $delta->addEntry($entry);
        }

        fclose($handle);

        return $delta;
    }

    /**
     * @return string[]
     */
    private function header(int $nplurals): array
    {
        $header = ['msgctxt', 'msgid', 'msgid_plural', 'reference'];

        for ($i = 0; $i < $nplurals; $i++) {
            $header[] = $i === 0 ? 'translation' : "translation_{$i}";
        }

        return $header;
    }

    /**
     * @param string[] $header
     * @return array<int, int> Ordered plural-position => CSV column index.
     */
    private function translationColumnIndexes(array $header): array
    {
        $indexes = [];

        foreach ($header as $columnIndex => $name) {
            if ($name === 'translation') {
                $indexes[0] = $columnIndex;
            } elseif (preg_match('/^translation_(\d+)$/', $name, $m)) {
                $indexes[(int) $m[1]] = $columnIndex;
            }
        }

        ksort($indexes);

        return $indexes;
    }
}
