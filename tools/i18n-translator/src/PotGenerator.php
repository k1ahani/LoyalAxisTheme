<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

/**
 * Turns the flat list of {@see ScannedString} occurrences produced by
 * {@see PluginScanner} into a single deduplicated {@see PoFile} template
 * (.pot), with standard WordPress-style headers.
 */
final class PotGenerator
{
    public function __construct(private readonly Config $config)
    {
    }

    /**
     * @param ScannedString[] $strings
     */
    public function generate(array $strings): PoFile
    {
        $pot = PoFile::createEmpty();
        $pot->headers = $this->buildHeaders();

        foreach ($strings as $string) {
            $key = $string->key();
            $existing = $pot->getEntry($key);

            if ($existing === null) {
                $entry = PoEntry::fromSingular($string->msgid, $string->context);
                $entry->msgidPlural = $string->msgidPlural;
                $entry->msgstr = $string->msgidPlural !== null ? ['', ''] : [''];
                $entry->references = [$string->reference];
                $entry->extractedComments = $string->extractedComments;
                $pot->addEntry($entry);
                continue;
            }

            if (!in_array($string->reference, $existing->references, true)) {
                $existing->references[] = $string->reference;
            }

            if ($existing->msgidPlural === null && $string->msgidPlural !== null) {
                $existing->msgidPlural = $string->msgidPlural;
                $existing->msgstr = ['', ''];
            }

            foreach ($string->extractedComments as $comment) {
                if (!in_array($comment, $existing->extractedComments, true)) {
                    $existing->extractedComments[] = $comment;
                }
            }
        }

        foreach ($pot->entries() as $entry) {
            sort($entry->references);
        }

        return $pot;
    }

    public function generateAndSave(array $strings): PoFile
    {
        $pot = $this->generate($strings);
        $pot->save($this->config->potPath());

        return $pot;
    }

    /**
     * @return array<string, string>
     */
    private function buildHeaders(): array
    {
        $now = date('Y-m-d H:iO');

        return [
            'Project-Id-Version' => $this->config->projectName() . ' ' . $this->config->projectVersion(),
            'Report-Msgid-Bugs-To' => $this->config->bugsAddress(),
            'POT-Creation-Date' => $now,
            'PO-Revision-Date' => $now,
            'Last-Translator' => 'FULL NAME <EMAIL@ADDRESS>',
            'Language-Team' => 'LANGUAGE <LL@li.org>',
            'Language' => 'en',
            'MIME-Version' => '1.0',
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Transfer-Encoding' => '8bit',
            'Plural-Forms' => 'nplurals=2; plural=(n != 1);',
            'X-Generator' => 'LA24 I18n Translator',
            'X-Domain' => $this->config->textDomain(),
        ];
    }
}
