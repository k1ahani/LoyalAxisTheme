<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

/**
 * Small terminal output helper. Uses plain ASCII prefixes rather than
 * ANSI color/unicode so behaviour stays predictable in CI logs and on
 * Windows terminals with no UTF-8 codepage configured.
 */
final class Console
{
    public function line(string $text = ''): void
    {
        fwrite(STDOUT, $text . PHP_EOL);
        // Flush immediately: when STDOUT is a pipe (e.g. run through
        // `composer`, or captured by another process) rather than a
        // terminal, PHP block-buffers it, which would hold back Claude's
        // live streamed output until the whole run finishes.
        fflush(STDOUT);
    }

    public function step(string $text): void
    {
        $this->line("==> {$text}");
    }

    public function info(string $text): void
    {
        $this->line("    {$text}");
    }

    public function success(string $text): void
    {
        $this->line("[OK] {$text}");
    }

    public function warn(string $text): void
    {
        fwrite(STDERR, "[WARN] {$text}" . PHP_EOL);
    }

    public function error(string $text): void
    {
        fwrite(STDERR, "[ERROR] {$text}" . PHP_EOL);
    }
}
