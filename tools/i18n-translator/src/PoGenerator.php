<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

/**
 * Merges a fresh .pot template into a single language's .po file.
 *
 * Rules, in order to satisfy "re-run safely without overwriting valid
 * existing translations unnecessarily":
 *  - Strings already translated in the existing .po keep their
 *    translation (and fuzzy flag) untouched; only their source
 *    references/comments are refreshed from the new .pot.
 *  - Strings present in the .pot but missing from the existing .po are
 *    added as new, untranslated entries.
 *  - Strings that existed before but disappeared from the .pot are moved
 *    into an obsolete ("#~") block rather than deleted outright, unless
 *    they were never translated (pure noise, safe to drop).
 *  - The file on disk is only rewritten when its serialized content
 *    actually changed, so re-running the tool is a no-op when nothing
 *    changed in the source.
 */
final class PoGenerator
{
    public function __construct(private readonly Config $config)
    {
    }

    /**
     * @return array{0: PoFile, 1: PoMergeResult}
     */
    public function generate(PoFile $pot, string $languageCode): array
    {
        $path = $this->config->poPath($languageCode);
        $existing = is_file($path) ? PoFile::loadFromFile($path) : null;

        $po = PoFile::createEmpty();
        $po->headers = $this->buildHeaders($pot, $languageCode, $existing);

        $newCount = 0;
        $keptCount = 0;
        $excludedCount = 0;
        $seenKeys = [];
        $excludePatterns = $this->config->excludedPathsFor($languageCode);

        foreach ($pot->entries() as $potEntry) {
            $seenKeys[$potEntry->key()] = true;

            $filteredRefs = $excludePatterns === []
                ? $potEntry->references
                : array_values(array_filter(
                    $potEntry->references,
                    static fn (string $ref) => !PathExclusion::matches($ref, $excludePatterns)
                ));

            // Every occurrence of this string lives under a path excluded
            // for this language: leave it out of the active po entirely,
            // but if it already had a real translation, preserve that
            // translation in the obsolete block rather than discarding it.
            if ($excludePatterns !== [] && $potEntry->references !== [] && $filteredRefs === []) {
                $existingEntry = $existing?->getEntry($potEntry->key());

                if ($existingEntry !== null && $existingEntry->isTranslated()) {
                    $po->obsoleteBlocks[] = $this->renderObsoleteBlock($existingEntry);
                }

                $excludedCount++;
                continue;
            }

            $existingEntry = $existing?->getEntry($potEntry->key());

            if ($existingEntry !== null) {
                $merged = $existingEntry->copy();
                $merged->references = $filteredRefs;
                $merged->extractedComments = $potEntry->extractedComments;

                if ($merged->msgidPlural === null && $potEntry->msgidPlural !== null) {
                    $merged->msgidPlural = $potEntry->msgidPlural;
                }

                // A file from another tool can have fewer forms than the language needs;
                // the missing ones become empty, so the entry counts as untranslated.
                if ($merged->isPlural()) {
                    $merged->msgstr = array_pad($merged->msgstr, PluralForms::npluralsFor($languageCode), '');
                }

                $po->addEntry($merged);
                $keptCount++;
                continue;
            }

            $entry = $potEntry->copy();
            $entry->references = $filteredRefs;
            $entry->msgstr = $potEntry->isPlural()
                ? array_fill(0, PluralForms::npluralsFor($languageCode), '')
                : [''];
            $po->addEntry($entry);
            $newCount++;
        }

        $obsoleteCount = 0;

        if ($existing !== null) {
            // Carry forward obsolete blocks from a previous run untouched.
            $po->obsoleteBlocks = array_merge($existing->obsoleteBlocks, $po->obsoleteBlocks);

            if ($this->config->keepObsoleteEntries()) {
                foreach ($existing->entries() as $oldEntry) {
                    if (isset($seenKeys[$oldEntry->key()]) || !$oldEntry->isTranslated()) {
                        continue;
                    }

                    $po->obsoleteBlocks[] = $this->renderObsoleteBlock($oldEntry);
                    $obsoleteCount++;
                }
            }
        }

        $changed = $existing === null || $this->stableSignature($existing) !== $this->stableSignature($po);

        $result = new PoMergeResult($languageCode, $newCount, $keptCount, $obsoleteCount, $excludedCount, $po->count(), $changed);

        return [$po, $result];
    }

    public function generateAndSave(PoFile $pot, string $languageCode): PoMergeResult
    {
        [$po, $result] = $this->generate($pot, $languageCode);

        if ($result->changed) {
            $po->save($this->config->poPath($languageCode));
        }

        return $result;
    }

    /**
     * @return array<string, string>
     */
    private function buildHeaders(PoFile $pot, string $languageCode, ?PoFile $existing): array
    {
        $headers = $pot->headers;
        $headers['Language'] = $languageCode;
        $headers['Plural-Forms'] = PluralForms::forLanguage($languageCode);
        $headers['PO-Revision-Date'] = date('Y-m-d H:iO');

        if ($existing !== null) {
            foreach (['Last-Translator', 'Language-Team'] as $preserved) {
                $value = $existing->getHeader($preserved);

                if ($value !== null && $value !== '') {
                    $headers[$preserved] = $value;
                }
            }
        }

        return $headers;
    }

    /**
     * Serializes a PoFile with volatile, always-changing header timestamps
     * stripped out, so two runs that produced identical entries compare
     * equal even though "PO-Revision-Date" would otherwise always differ.
     */
    private function stableSignature(PoFile $po): string
    {
        $stable = PoFile::createEmpty();
        $stable->headers = $po->headers;
        unset($stable->headers['PO-Revision-Date'], $stable->headers['POT-Creation-Date']);

        foreach ($po->entries() as $entry) {
            $stable->addEntry($entry);
        }

        $stable->obsoleteBlocks = $po->obsoleteBlocks;

        return $stable->toString();
    }

    private function renderObsoleteBlock(PoEntry $entry): string
    {
        $lines = [];

        if ($entry->context !== null) {
            $lines[] = '#~ msgctxt "' . addcslashes($entry->context, '"\\') . '"';
        }

        $lines[] = '#~ msgid "' . addcslashes($entry->msgid, '"\\') . '"';

        if ($entry->isPlural()) {
            $lines[] = '#~ msgid_plural "' . addcslashes((string) $entry->msgidPlural, '"\\') . '"';

            foreach ($entry->msgstr as $i => $value) {
                $lines[] = "#~ msgstr[{$i}] \"" . addcslashes($value, '"\\') . '"';
            }
        } else {
            $lines[] = '#~ msgstr "' . addcslashes($entry->msgstr[0] ?? '', '"\\') . '"';
        }

        return implode("\n", $lines);
    }
}
