<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

/**
 * A single translatable-string occurrence found by {@see PluginScanner},
 * before being deduplicated/merged into a {@see PoFile} by the
 * {@see PotGenerator}.
 */
final class ScannedString
{
    /**
     * @param string[] $extractedComments
     */
    public function __construct(
        public readonly ?string $context,
        public readonly string $msgid,
        public readonly ?string $msgidPlural,
        public readonly string $reference,
        public readonly array $extractedComments = []
    ) {
    }

    public function key(): string
    {
        return $this->context !== null ? $this->context . "\x04" . $this->msgid : $this->msgid;
    }
}
