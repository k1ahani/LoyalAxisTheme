<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

/**
 * Stats returned by {@see PoGenerator} describing how a language's .po
 * file changed (or didn't) after merging in the latest .pot.
 */
final class PoMergeResult
{
    public function __construct(
        public readonly string $languageCode,
        public readonly int $newEntries,
        public readonly int $keptEntries,
        public readonly int $obsoleteEntries,
        public readonly int $excludedEntries,
        public readonly int $totalEntries,
        public readonly bool $changed
    ) {
    }
}
