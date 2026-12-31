<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

use FilesystemIterator;
use RecursiveCallbackFilterIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;

/**
 * Walks the plugin source tree and extracts every translatable string
 * whose text-domain argument matches the configured domain, using PHP's
 * own tokenizer (not regex) so it survives nested parentheses, heredocs,
 * and commented-out code.
 *
 * Only string arguments that are plain literals (no variables, no
 * concatenation) can be extracted — that mirrors the limitation every
 * gettext scanner (including WP-CLI's `wp i18n make-pot`) has, since a
 * dynamic string has no fixed msgid to translate.
 */
final class PluginScanner
{
    /**
     * function name => argument-index map (0-based, matching the WP i18n
     * keyword spec used by Poedit/wp-cli: text, plural, context, domain).
     */
    private const FUNCTION_SIGNATURES = [
        '__' => ['text' => 0, 'plural' => null, 'context' => null, 'domain' => 1],
        '_e' => ['text' => 0, 'plural' => null, 'context' => null, 'domain' => 1],
        'translate' => ['text' => 0, 'plural' => null, 'context' => null, 'domain' => 1],
        'esc_html__' => ['text' => 0, 'plural' => null, 'context' => null, 'domain' => 1],
        'esc_html_e' => ['text' => 0, 'plural' => null, 'context' => null, 'domain' => 1],
        'esc_attr__' => ['text' => 0, 'plural' => null, 'context' => null, 'domain' => 1],
        'esc_attr_e' => ['text' => 0, 'plural' => null, 'context' => null, 'domain' => 1],
        '_x' => ['text' => 0, 'plural' => null, 'context' => 1, 'domain' => 2],
        '_ex' => ['text' => 0, 'plural' => null, 'context' => 1, 'domain' => 2],
        'esc_html_x' => ['text' => 0, 'plural' => null, 'context' => 1, 'domain' => 2],
        'esc_attr_x' => ['text' => 0, 'plural' => null, 'context' => 1, 'domain' => 2],
        '_n' => ['text' => 0, 'plural' => 1, 'context' => null, 'domain' => 3],
        '_n_noop' => ['text' => 0, 'plural' => 1, 'context' => null, 'domain' => 2],
        '_nx' => ['text' => 0, 'plural' => 1, 'context' => 3, 'domain' => 4],
        '_nx_noop' => ['text' => 0, 'plural' => 1, 'context' => 2, 'domain' => 3],
    ];

    /** Not-a-plain-call guards: token ids that, if immediately before the function name, disqualify the match. */
    private const CALL_DISQUALIFIERS = [T_OBJECT_OPERATOR, T_DOUBLE_COLON, T_FUNCTION, T_NEW];

    private int $skippedDynamicCount = 0;

    public function __construct(private readonly Config $config)
    {
    }

    public function getSkippedDynamicCount(): int
    {
        return $this->skippedDynamicCount;
    }

    /**
     * @return ScannedString[]
     */
    public function scan(): array
    {
        $this->skippedDynamicCount = 0;
        $results = $this->scanThemeHeader();

        foreach ($this->findFiles() as $file) {
            foreach ($this->scanFile($file) as $string) {
                $results[] = $string;
            }
        }

        return $results;
    }

    /**
     * WordPress translates these style.css headers on the Themes screen.
     *
     * @return ScannedString[]
     */
    private function scanThemeHeader(): array
    {
        $path = $this->config->pluginPath() . '/style.css';
        $css = is_file($path) ? (string) file_get_contents($path) : '';
        $results = [];

        foreach (['Theme Name', 'Description'] as $field) {
            if (preg_match('/^' . $field . ':[ \t]*(\S.*?)\s*$/m', $css, $m)) {
                $results[] = new ScannedString(null, $m[1], null, 'style.css', [$field . ' of the theme']);
            }
        }

        return $results;
    }

    /**
     * @return \Generator<string>
     */
    private function findFiles(): \Generator
    {
        $root = rtrim($this->config->pluginPath(), '/\\');
        $extensions = array_map('strtolower', $this->config->scanExtensions());
        $excludeDirs = array_map(static fn (string $d) => trim($d, '/\\'), $this->config->scanExcludeDirs());
        $excludeFiles = $this->config->scanExcludeFiles();

        if (!is_dir($root)) {
            return;
        }

        $filter = new RecursiveCallbackFilterIterator(
            new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
            static function (SplFileInfo $file, string $key, RecursiveDirectoryIterator $iterator) use ($excludeDirs) {
                if ($iterator->hasChildren()) {
                    return !in_array($file->getFilename(), $excludeDirs, true);
                }

                return true;
            }
        );

        $iterator = new RecursiveIteratorIterator($filter);

        foreach ($iterator as $file) {
            /** @var SplFileInfo $file */
            if (!$file->isFile()) {
                continue;
            }

            if (!in_array(strtolower($file->getExtension()), $extensions, true)) {
                continue;
            }

            $relative = str_replace('\\', '/', ltrim(substr($file->getPathname(), strlen($root)), '/\\'));

            if (in_array($relative, $excludeFiles, true)) {
                continue;
            }

            yield $file->getPathname();
        }
    }

    /**
     * @return ScannedString[]
     */
    private function scanFile(string $absolutePath): array
    {
        $code = file_get_contents($absolutePath);

        if ($code === false || !str_contains($code, $this->config->textDomain())) {
            // Fast path: the domain string must appear somewhere in the file
            // for any call to match; skip tokenizing files that can't match.
            return [];
        }

        $tokens = token_get_all($code);
        $count = count($tokens);
        $root = rtrim($this->config->pluginPath(), '/\\');
        $relative = str_replace('\\', '/', ltrim(substr($absolutePath, strlen($root)), '/\\'));

        $results = [];
        $lastTranslatorComment = null;

        for ($i = 0; $i < $count; $i++) {
            $token = $tokens[$i];

            if (!is_array($token)) {
                continue;
            }

            [$id, $text, $line] = $token;

            if ($id === T_COMMENT || $id === T_DOC_COMMENT) {
                if (preg_match('/translators\s*:\s*(.+)/is', $text, $m)) {
                    $lastTranslatorComment = ['text' => trim($m[1], " \t\n\r\0\x0B*/"), 'line' => $line];
                }
                continue;
            }

            if ($id !== T_STRING || !isset(self::FUNCTION_SIGNATURES[$text])) {
                continue;
            }

            if ($this->isDisqualifiedCall($tokens, $i)) {
                continue;
            }

            $openParenIndex = $this->nextMeaningfulIndex($tokens, $i + 1, $count);

            if ($openParenIndex === null || $tokens[$openParenIndex] !== '(') {
                continue;
            }

            [$args, $endIndex] = $this->extractArguments($tokens, $openParenIndex, $count);

            if ($args !== null) {
                $signature = self::FUNCTION_SIGNATURES[$text];
                $comment = ($lastTranslatorComment !== null && $line - $lastTranslatorComment['line'] <= 3)
                    ? [$lastTranslatorComment['text']]
                    : [];

                $scanned = $this->buildScannedString($signature, $args, $relative, $line, $comment);

                if ($scanned !== null) {
                    $results[] = $scanned;
                }
            }

            $i = $endIndex;
        }

        return $results;
    }

    private function isDisqualifiedCall(array $tokens, int $index): bool
    {
        $prevIndex = $index - 1;

        while ($prevIndex >= 0 && is_array($tokens[$prevIndex]) && $tokens[$prevIndex][0] === T_WHITESPACE) {
            $prevIndex--;
        }

        if ($prevIndex < 0) {
            return false;
        }

        $prev = $tokens[$prevIndex];

        return is_array($prev) && in_array($prev[0], self::CALL_DISQUALIFIERS, true);
    }

    private function nextMeaningfulIndex(array $tokens, int $from, int $count): ?int
    {
        for ($i = $from; $i < $count; $i++) {
            $t = $tokens[$i];

            if (is_array($t) && ($t[0] === T_WHITESPACE || $t[0] === T_COMMENT || $t[0] === T_DOC_COMMENT)) {
                continue;
            }

            return $i;
        }

        return null;
    }

    /**
     * @return array{0: array<int, array{type: string, value?: string}>|null, 1: int}
     */
    private function extractArguments(array $tokens, int $openParenIndex, int $count): array
    {
        $depth = 0;
        $argTokenLists = [];
        $current = [];
        $i = $openParenIndex;

        for (; $i < $count; $i++) {
            $t = $tokens[$i];
            $text = is_array($t) ? $t[1] : $t;

            if ($text === '(' || $text === '[') {
                $depth++;
                if ($depth === 1 && $text === '(') {
                    continue;
                }
                $current[] = $t;
                continue;
            }

            if ($text === ')' || $text === ']') {
                $depth--;
                if ($depth === 0 && $text === ')') {
                    $argTokenLists[] = $current;
                    break;
                }
                $current[] = $t;
                continue;
            }

            if ($depth === 1 && $text === ',') {
                $argTokenLists[] = $current;
                $current = [];
                continue;
            }

            $current[] = $t;
        }

        if ($depth !== 0) {
            $this->skippedDynamicCount++;

            return [null, $i];
        }

        // A no-argument call "foo()" yields one empty token list; treat as zero args.
        if (count($argTokenLists) === 1 && $this->isEmptyArgument($argTokenLists[0])) {
            return [[], $i];
        }

        $args = array_map(fn (array $argTokens) => $this->resolveArgument($argTokens), $argTokenLists);

        return [$args, $i];
    }

    private function isEmptyArgument(array $tokens): bool
    {
        foreach ($tokens as $t) {
            if (!is_array($t) || ($t[0] !== T_WHITESPACE && $t[0] !== T_COMMENT && $t[0] !== T_DOC_COMMENT)) {
                return false;
            }
        }

        return true;
    }

    /**
     * @return array{type: string, value?: string}
     */
    private function resolveArgument(array $tokens): array
    {
        $meaningful = array_values(array_filter($tokens, static function ($t) {
            return !(is_array($t) && in_array($t[0], [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT], true));
        }));

        if (count($meaningful) === 1 && is_array($meaningful[0]) && $meaningful[0][0] === T_CONSTANT_ENCAPSED_STRING) {
            return ['type' => 'string', 'value' => $this->decodePhpStringLiteral($meaningful[0][1])];
        }

        if ($meaningful === []) {
            return ['type' => 'empty'];
        }

        $this->skippedDynamicCount++;

        return ['type' => 'dynamic'];
    }

    private function decodePhpStringLiteral(string $raw): string
    {
        $quote = $raw[0];
        $inner = substr($raw, 1, -1);

        if ($quote === "'") {
            return str_replace(["\\\\", "\\'"], ['\\', "'"], $inner);
        }

        $inner = strtr($inner, [
            '\\n' => "\n", '\\r' => "\r", '\\t' => "\t", '\\v' => "\v",
            '\\e' => "\x1B", '\\f' => "\f", '\\$' => '$', '\\"' => '"', '\\\\' => '\\',
        ]);

        $inner = (string) preg_replace_callback('/\\\\x([0-9A-Fa-f]{1,2})/', static fn (array $m) => chr((int) hexdec($m[1])), $inner);
        $inner = (string) preg_replace_callback('/\\\\u\{([0-9A-Fa-f]+)}/', static fn (array $m) => mb_chr((int) hexdec($m[1]), 'UTF-8'), $inner);

        return $inner;
    }

    /**
     * @param array<int, array{type: string, value?: string}> $args
     * @param string[] $comments
     */
    private function buildScannedString(array $signature, array $args, string $relative, int $line, array $comments): ?ScannedString
    {
        $domainArg = $args[$signature['domain']] ?? null;

        if ($domainArg === null || $domainArg['type'] !== 'string' || $domainArg['value'] !== $this->config->textDomain()) {
            return null;
        }

        $textArg = $args[$signature['text']] ?? null;

        if ($textArg === null || $textArg['type'] !== 'string' || $textArg['value'] === '') {
            return null;
        }

        $pluralValue = null;

        if ($signature['plural'] !== null) {
            $pluralArg = $args[$signature['plural']] ?? null;

            if ($pluralArg === null || $pluralArg['type'] !== 'string') {
                return null;
            }

            $pluralValue = $pluralArg['value'];
        }

        $contextValue = null;

        if ($signature['context'] !== null) {
            $contextArg = $args[$signature['context']] ?? null;

            if ($contextArg !== null && $contextArg['type'] === 'string') {
                $contextValue = $contextArg['value'];
            }
        }

        return new ScannedString($contextValue, $textArg['value'], $pluralValue, "{$relative}:{$line}", $comments);
    }
}
