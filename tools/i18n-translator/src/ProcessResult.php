<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

final class ProcessResult
{
    public function __construct(
        public readonly int $exitCode,
        public readonly string $stdout,
        public readonly string $stderr,
        public readonly bool $timedOut
    ) {
    }

    public function isSuccessful(): bool
    {
        return $this->exitCode === 0 && !$this->timedOut;
    }
}
