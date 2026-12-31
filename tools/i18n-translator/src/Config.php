<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

use LoyalAxis\I18nTranslator\Exceptions\TranslatorException;

/**
 * Typed access to the translator configuration.
 *
 * Configuration is a plain PHP array (see config.example.php) merged on top
 * of {@see Config::defaults()}. Every path in the config is resolved to an
 * absolute path relative to the config file's directory when it is not
 * already absolute.
 */
final class Config
{
    /** @var array<string, mixed> */
    private array $values;

    private string $baseDir;

    /**
     * @param array<string, mixed> $values
     */
    private function __construct(array $values, string $baseDir)
    {
        $this->values = $values;
        $this->baseDir = $baseDir;
    }

    public static function fromFile(string $path): self
    {
        if (!is_file($path)) {
            throw new TranslatorException("Configuration file not found: {$path}");
        }

        $loaded = require $path;

        if (!is_array($loaded)) {
            throw new TranslatorException("Configuration file must return an array: {$path}");
        }

        return self::fromArray($loaded, dirname($path));
    }

    /**
     * @param array<string, mixed> $values
     */
    public static function fromArray(array $values, string $baseDir): self
    {
        $config = array_replace_recursive(self::defaults(), $values);

        foreach (['plugin_path', 'languages_file', 'output_dir', 'prompt_template', 'prompt_extra_template', 'glossary_reference_dir', 'react_output_dir', 'react_prompt_rules', 'inline_system_prompt', 'inline_prompt_template', 'terminology_dir'] as $pathKey) {
            if (!empty($config[$pathKey])) {
                $config[$pathKey] = self::resolvePath((string) $config[$pathKey], $baseDir);
            }
        }

        return new self($config, $baseDir);
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        $toolRoot = dirname(__DIR__);
        $pluginRoot = dirname($toolRoot, 2);

        return [
            'plugin_path' => $pluginRoot,
            'text_domain' => 'la24core',
            'project_name' => 'LoyalAxis CRM',
            'project_version' => null,
            'bugs_address' => '',
            'languages_file' => $toolRoot . '/languages.txt',
            'output_dir' => $pluginRoot . '/languages',
            'pot_filename' => null,
            'catalog_filename' => '{domain}-{locale}', // .po/.mo base name; a theme needs '{locale}'
            'scan_extensions' => ['php'],
            'scan_exclude_dirs' => [
                '.git', 'vendor', 'node_modules', 'tests', 'dist', 'build',
                'languages', 'tools', '.claude', 'assets', 'docs',
            ],
            'scan_exclude_files' => [],
            'language_exclude_paths' => [],
            'keep_obsolete_entries' => true,
            'claude_command' => 'claude',
            'claude_mode' => 'inline',
            'claude_args' => ['--allowed-tools', 'Read,Edit,Write,Grep,Glob'],
            'claude_inline_args' => [],
            'claude_timeout' => 1800,
            'claude_stream' => true,
            'glossary_enabled' => true,
            'glossary_max_terms' => 150,
            'terminology_dir' => $toolRoot . '/terminology',
            'dedupe_by_source' => false,
            'prompt_template' => dirname(__DIR__) . '/prompts/translate.prompt.tpl',
            'inline_system_prompt' => dirname(__DIR__) . '/prompts/translate-inline.system.tpl',
            'inline_prompt_template' => dirname(__DIR__) . '/prompts/translate-inline.prompt.tpl',
            'skip_existing_translated' => true,
            'backup_before_translate' => true,
            'validate_placeholders' => true,
            'translate_batch_size' => 200,
            'translate_max_batches' => 0,
            'wait_on_rate_limit' => true,
            'compile_mo' => true,
            'prompt_extra_template' => null,
            'glossary_reference_dir' => null,
            'react_locale_dirs' => ['src/plugins/*/locales', 'src/shared/*/locales'],
            'react_output_dir' => $pluginRoot . '/languages/react',
            'react_locale_codes' => [],
            'react_prompt_rules' => dirname(__DIR__) . '/prompts/translate-react.rules.tpl',
        ];
    }

    private static function resolvePath(string $path, string $baseDir): string
    {
        $isAbsolute = (bool) preg_match('#^(/|[A-Za-z]:[\\\\/])#', $path);

        return $isAbsolute ? $path : rtrim($baseDir, '/\\') . DIRECTORY_SEPARATOR . $path;
    }

    public function pluginPath(): string
    {
        return (string) $this->values['plugin_path'];
    }

    public function textDomain(): string
    {
        return (string) $this->values['text_domain'];
    }

    public function projectName(): string
    {
        return (string) $this->values['project_name'];
    }

    public function projectVersion(): string
    {
        if (!empty($this->values['project_version'])) {
            return (string) $this->values['project_version'];
        }

        return $this->detectPluginVersion() ?? '1.0.0';
    }

    private function detectPluginVersion(): ?string
    {
        $mainFile = $this->pluginPath() . '/' . $this->textDomain() . '.php';

        if (!is_file($mainFile)) {
            return null;
        }

        $head = file_get_contents($mainFile, false, null, 0, 8192);

        if ($head !== false && preg_match('/^\s*\*\s*Version:\s*(.+)$/mi', $head, $m)) {
            return trim($m[1]);
        }

        return null;
    }

    public function bugsAddress(): string
    {
        return (string) $this->values['bugs_address'];
    }

    public function languagesFile(): string
    {
        return (string) $this->values['languages_file'];
    }

    public function outputDir(): string
    {
        return (string) $this->values['output_dir'];
    }

    public function potFilename(): string
    {
        return (string) ($this->values['pot_filename'] ?? ($this->textDomain() . '.pot'));
    }

    public function potPath(): string
    {
        return rtrim($this->outputDir(), '/\\') . '/' . $this->potFilename();
    }

    public function poPath(string $languageCode): string
    {
        return rtrim($this->outputDir(), '/\\') . '/' . $this->catalogName($languageCode) . '.po';
    }

    public function moPath(string $languageCode): string
    {
        return rtrim($this->outputDir(), '/\\') . '/' . $this->catalogName($languageCode) . '.mo';
    }

    private function catalogName(string $languageCode): string
    {
        return strtr((string) $this->values['catalog_filename'], ['{domain}' => $this->textDomain(), '{locale}' => $languageCode]);
    }

    /**
     * @return string[]
     */
    public function scanExtensions(): array
    {
        return (array) $this->values['scan_extensions'];
    }

    /**
     * @return string[]
     */
    public function scanExcludeDirs(): array
    {
        return (array) $this->values['scan_exclude_dirs'];
    }

    /**
     * @return string[]
     */
    public function scanExcludeFiles(): array
    {
        return (array) $this->values['scan_exclude_files'];
    }

    public function keepObsoleteEntries(): bool
    {
        return (bool) $this->values['keep_obsolete_entries'];
    }

    /**
     * Path substrings excluded from a specific language's .po, merged from
     * both the exact language code and its base language (e.g. a pattern
     * registered under "fr" applies to "fr_FR" too).
     *
     * @return string[]
     */
    public function excludedPathsFor(string $languageCode): array
    {
        $map = (array) $this->values['language_exclude_paths'];
        $base = strtolower(explode('_', $languageCode)[0]);

        $exact = (array) ($map[$languageCode] ?? []);
        $baseMatches = $base !== strtolower($languageCode) ? (array) ($map[$base] ?? []) : [];

        return array_values(array_unique(array_merge($exact, $baseMatches)));
    }

    public function claudeCommand(): string
    {
        return (string) $this->values['claude_command'];
    }

    /**
     * @return string[]
     */
    public function claudeArgs(): array
    {
        return array_map('strval', (array) $this->values['claude_args']);
    }

    /**
     * "inline" (default): the pending strings go into the prompt as compact
     * JSON lines and Claude answers with a JSON object of translations, in
     * one turn with no tools, no MCP servers and a short system prompt. The
     * tool writes the answer into the pending file itself.
     * "file": Claude edits the pending .po file with its file tools (the
     * original behavior, kept as a fallback).
     */
    public function claudeMode(): string
    {
        return $this->values['claude_mode'] === 'file' ? 'file' : 'inline';
    }

    /**
     * Extra arguments for the inline mode (e.g. --model, --effort), used
     * instead of claude_args. The flags that turn off tools, MCP servers and
     * the default system prompt are always added by ClaudeTranslator.
     *
     * @return string[]
     */
    public function claudeInlineArgs(): array
    {
        return array_map('strval', (array) $this->values['claude_inline_args']);
    }

    public function inlineSystemPrompt(): string
    {
        return (string) $this->values['inline_system_prompt'];
    }

    public function inlinePromptTemplate(): string
    {
        return (string) $this->values['inline_prompt_template'];
    }

    /**
     * Folder holding terms.json (the product terms shared by every language)
     * and one {lang}.json with their approved translations. See {@see Terminology}.
     */
    public function terminologyDir(): string
    {
        return (string) $this->values['terminology_dir'];
    }

    /**
     * Whether pending entries with the same English text (and notes) are sent
     * once per batch regardless of msgctxt. On for the React catalogs, whose
     * msgctxt is only the JSON key; their translation memory already treats
     * equal English texts as one string.
     */
    public function dedupeBySource(): bool
    {
        return (bool) $this->values['dedupe_by_source'];
    }

    public function claudeTimeout(): int
    {
        return (int) $this->values['claude_timeout'];
    }

    /**
     * When true, Claude is invoked with `--output-format stream-json` and
     * its activity (narration + Read/Grep/Edit tool calls) is streamed to
     * the console live. When false, it falls back to a single buffered
     * `-p` invocation that only prints once it finishes.
     */
    public function claudeStream(): bool
    {
        return (bool) $this->values['claude_stream'];
    }

    /**
     * When true, a cached terminology glossary (already-approved
     * "term => translation" pairs mined from the master .po) is injected
     * into the prompt so Claude reuses approved terms directly instead of
     * re-deriving them by grepping the reference .po on every run.
     * See {@see TermGlossary}.
     */
    public function glossaryEnabled(): bool
    {
        return (bool) $this->values['glossary_enabled'];
    }

    /**
     * Upper bound on how many glossary terms are injected into a single
     * prompt (the most relevant to the pending batch are kept), to keep
     * prompt size and token usage bounded.
     */
    public function glossaryMaxTerms(): int
    {
        return (int) $this->values['glossary_max_terms'];
    }

    public function promptTemplate(): string
    {
        return (string) $this->values['prompt_template'];
    }

    public function skipExistingTranslated(): bool
    {
        return (bool) $this->values['skip_existing_translated'];
    }

    public function backupBeforeTranslate(): bool
    {
        return (bool) $this->values['backup_before_translate'];
    }

    public function validatePlaceholders(): bool
    {
        return (bool) $this->values['validate_placeholders'];
    }

    /**
     * Pending entries sent to Claude per invocation. Large runs (a new
     * language) are split into batches of this size; 0 sends everything at once.
     */
    public function translateBatchSize(): int
    {
        return max(0, (int) $this->values['translate_batch_size']);
    }

    /** Most batches one `translate` run sends per language (0 = until nothing is pending). */
    public function translateMaxBatches(): int
    {
        return max(0, (int) $this->values['translate_max_batches']);
    }

    /** Whether `translate` sleeps until a Claude usage limit resets and retries the batch, instead of stopping. */
    public function waitOnRateLimit(): bool
    {
        return (bool) $this->values['wait_on_rate_limit'];
    }

    /** Whether finalizing a translation also compiles the .mo (off for the React catalogs). */
    public function compileMo(): bool
    {
        return (bool) $this->values['compile_mo'];
    }

    /** Extra prompt rules appended to the main template, or null. */
    public function promptExtraTemplate(): ?string
    {
        return $this->values['prompt_extra_template'] !== null ? (string) $this->values['prompt_extra_template'] : null;
    }

    /**
     * A second languages/ directory whose "{text_domain}-{lang}.po" also feeds
     * the glossary and the translation memory (the PHP catalogs, for the React target).
     */
    public function glossaryReferenceDir(): ?string
    {
        return $this->values['glossary_reference_dir'] !== null ? (string) $this->values['glossary_reference_dir'] : null;
    }

    public function referencePoPath(string $languageCode): ?string
    {
        $dir = $this->glossaryReferenceDir();

        return $dir !== null ? rtrim($dir, '/\\') . '/' . $this->catalogName($languageCode) . '.po' : null;
    }

    /** @return string[] Globs, relative to plugin_path, of folders holding en.json + {lang}.json files. */
    public function reactLocaleDirs(): array
    {
        return array_map('strval', (array) $this->values['react_locale_dirs']);
    }

    /** @return array<string, string> WordPress locale => JSON file name, where the base language is not enough (e.g. 'pt_BR' => 'pt-BR'). */
    public function reactLocaleCodes(): array
    {
        return (array) $this->values['react_locale_codes'];
    }

    /**
     * The same configuration pointed at the React catalogs: .po files built
     * from the JSON locale files, kept in react_output_dir, never compiled
     * to .mo, with the React prompt rules and the PHP .po as a glossary source.
     */
    public function forReactTarget(): self
    {
        return $this->withOverrides([
            'output_dir' => (string) $this->values['react_output_dir'],
            'compile_mo' => false,
            'prompt_extra_template' => (string) $this->values['react_prompt_rules'],
            'glossary_reference_dir' => $this->outputDir(),
            'dedupe_by_source' => true,
        ]);
    }

    public function withOverrides(array $overrides): self
    {
        $merged = array_replace($this->values, array_filter($overrides, static fn ($v) => $v !== null));

        return self::fromArray($merged, $this->baseDir);
    }
}
