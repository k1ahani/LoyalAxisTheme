<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

/**
 * A single translatable unit inside a .po/.pot file.
 */
final class PoEntry
{
    public ?string $context = null;

    public string $msgid = '';

    public ?string $msgidPlural = null;

    /** @var array<int, string> Index 0 holds the singular translation. */
    public array $msgstr = [''];

    /** @var string[] "file.php:123" style source references. */
    public array $references = [];

    /** @var string[] "#." translator-facing comments extracted from source. */
    public array $extractedComments = [];

    /** @var string[] Plain "#" comments left by a human translator. */
    public array $translatorComments = [];

    /** @var string[] "#," flags, e.g. "fuzzy", "php-format". */
    public array $flags = [];

    public static function fromSingular(string $msgid, ?string $context = null): self
    {
        $entry = new self();
        $entry->msgid = $msgid;
        $entry->context = $context;

        return $entry;
    }

    /**
     * Unique identity used to match the same logical string across the
     * .pot and per-language .po files, per the gettext convention of
     * joining context and msgid with an EOT (0x04) byte.
     */
    public function key(): string
    {
        return $this->context !== null ? $this->context . "\x04" . $this->msgid : $this->msgid;
    }

    public function isPlural(): bool
    {
        return $this->msgidPlural !== null;
    }

    public function isFuzzy(): bool
    {
        return in_array('fuzzy', $this->flags, true);
    }

    public function setFuzzy(bool $fuzzy): void
    {
        $this->flags = array_values(array_filter($this->flags, static fn ($f) => $f !== 'fuzzy'));

        if ($fuzzy) {
            $this->flags[] = 'fuzzy';
        }
    }

    public function isTranslated(): bool
    {
        if ($this->msgstr === []) {
            return false;
        }

        foreach ($this->msgstr as $translation) {
            if (trim($translation) === '') {
                return false;
            }
        }

        return true;
    }

    public function needsTranslation(): bool
    {
        return $this->isFuzzy() || !$this->isTranslated();
    }

    public function copy(): self
    {
        return clone $this;
    }
}
