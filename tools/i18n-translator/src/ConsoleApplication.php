<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

use LoyalAxis\I18nTranslator\Exceptions\TranslatorException;

/**
 * CLI front-controller: parses argv, wires the other classes together,
 * and prints progress. This is the only class that knows about "commands"
 * — everything else is a plain, independently testable service.
 */
final class ConsoleApplication
{
    private readonly Console $console;

    /**
     * @param string[] $argv
     */
    public function __construct(private readonly array $argv)
    {
        $this->console = new Console();
    }

    public function run(): int
    {
        [$command, $options] = $this->parseArgv();

        if ($command === null || in_array($command, ['help', '--help', '-h'], true)) {
            return $this->commandHelp();
        }

        try {
            $config = $this->loadConfig($options);
            $target = is_string($options['target'] ?? null) ? $options['target'] : 'php';

            if ($target === 'react') {
                return $this->runReact($command, $config->forReactTarget(), $options);
            }

            if ($target !== 'php') {
                throw new TranslatorException("Unknown --target: {$target} (use php or react)");
            }

            return match ($command) {
                'scan' => $this->commandScan($config),
                'pot' => $this->commandPot($config, $options),
                'po' => $this->commandPo($config, $options),
                'translate' => $this->commandTranslate($config, $options),
                'csv-export' => $this->commandCsvExport($config, $options),
                'compile' => $this->commandCompile($config, $options),
                'all' => $this->commandAll($config, $options),
                'terms' => $this->commandTerms($config, $options),
                default => $this->unknownCommand($command),
            };
        } catch (TranslatorException $e) {
            $this->console->error($e->getMessage());

            return 1;
        }
    }

    /**
     * @return array{0: ?string, 1: array<string, string|bool>}
     */
    private function parseArgv(): array
    {
        $args = array_slice($this->argv, 1);
        $command = null;
        $options = [];

        foreach ($args as $arg) {
            if (str_starts_with($arg, '--')) {
                $body = substr($arg, 2);

                if (str_contains($body, '=')) {
                    [$key, $value] = explode('=', $body, 2);
                    $options[$key] = $value;
                } else {
                    $options[$body] = true;
                }

                continue;
            }

            // A second command is an error, not something to ignore: `translate compile` must not start a translation.
            $command = $command === null ? $arg : "{$command} {$arg}";
        }

        return [$command, $options];
    }

    /**
     * @param array<string, string|bool> $options
     */
    private function loadConfig(array $options): Config
    {
        $toolRoot = dirname(__DIR__);
        $configPath = is_string($options['config'] ?? null) ? $options['config'] : $toolRoot . '/config.php';

        $config = is_file($configPath)
            ? Config::fromFile($configPath)
            : Config::fromArray([], $toolRoot);

        $optionToConfigKey = [
            'plugin-path' => 'plugin_path',
            'text-domain' => 'text_domain',
            'output-dir' => 'output_dir',
            'languages' => 'languages_file',
            'batch-size' => 'translate_batch_size',
            'max-batches' => 'translate_max_batches',
            'mode' => 'claude_mode',
        ];

        $overrides = [];

        foreach ($optionToConfigKey as $optionKey => $configKey) {
            if (isset($options[$optionKey]) && is_string($options[$optionKey])) {
                $overrides[$configKey] = $options[$optionKey];
            }
        }

        return $overrides === [] ? $config : $config->withOverrides($overrides);
    }

    /**
     * @param array<string, string|bool> $options
     * @return string[]
     */
    private function targetLanguages(Config $config, array $options): array
    {
        if (isset($options['lang']) && is_string($options['lang'])) {
            return array_values(array_filter(array_map('trim', explode(',', $options['lang']))));
        }

        return (new LanguageLoader())->load($config->languagesFile());
    }

    private function commandScan(Config $config): int
    {
        $this->console->step("Scanning {$config->pluginPath()} for '{$config->textDomain()}' strings...");

        $scanner = new PluginScanner($config);
        $strings = $scanner->scan();

        $this->console->success(sprintf('Found %d translatable string occurrence(s).', count($strings)));

        if ($scanner->getSkippedDynamicCount() > 0) {
            $this->console->warn(sprintf(
                '%d call(s) used a non-literal argument and were skipped (dynamic strings cannot be extracted).',
                $scanner->getSkippedDynamicCount()
            ));
        }

        return 0;
    }

    /**
     * @param array<string, string|bool> $options
     */
    private function commandPot(Config $config, array $options): int
    {
        $dryRun = !empty($options['dry-run']);

        $this->console->step("Scanning {$config->pluginPath()}...");
        $scanner = new PluginScanner($config);
        $strings = $scanner->scan();

        $pot = (new PotGenerator($config))->generate($strings);

        if (!$dryRun) {
            $pot->save($config->potPath());
        }

        $this->console->success(sprintf(
            '%s %s (%d unique string(s) from %d occurrence(s)).',
            $dryRun ? 'Would generate' : 'Generated',
            $config->potPath(),
            $pot->count(),
            count($strings)
        ));

        return 0;
    }

    /**
     * @param array<string, string|bool> $options
     */
    private function commandPo(Config $config, array $options): int
    {
        $dryRun = !empty($options['dry-run']);
        $pot = $this->ensurePot($config, $dryRun);
        $languages = $this->targetLanguages($config, $options);

        if ($languages === []) {
            $this->console->warn("No languages listed in {$config->languagesFile()}");

            return 0;
        }

        $generator = new PoGenerator($config);

        foreach ($languages as $lang) {
            [$po, $result] = $generator->generate($pot, $lang);

            if (!$dryRun && $result->changed) {
                $po->save($config->poPath($lang));
            }

            $this->reportMerge($lang, $result, $dryRun);
        }

        return 0;
    }

    /**
     * @param array<string, string|bool> $options
     */
    private function commandTranslate(Config $config, array $options): int
    {
        $dryRun = !empty($options['dry-run']);
        $force = !empty($options['force']);
        $autoApprove = !empty($options['auto-approve']);

        $this->console->step("Scanning {$config->pluginPath()}...");
        $scanner = new PluginScanner($config);
        $strings = $scanner->scan();
        $pot = (new PotGenerator($config))->generate($strings);

        if (!$dryRun) {
            $pot->save($config->potPath());
        }

        $languages = $this->targetLanguages($config, $options);
        $generator = new PoGenerator($config);
        $summaryRows = [];

        foreach ($languages as $lang) {
            [$po, $result] = $generator->generate($pot, $lang);

            if (!$dryRun && $result->changed) {
                $po->save($config->poPath($lang));
            }

            $this->reportMerge($lang, $result, $dryRun);

            $awaiting = $force ? null : $this->awaitingReview($config, $lang, $po);
            $awaitingPending = count(array_filter(
                $awaiting?->entries() ?? [],
                static fn (PoEntry $e) => (bool) $po->getEntry($e->key())?->needsTranslation()
            ));
            $alreadyTranslated = count(array_filter(
                $po->entries(),
                static fn (PoEntry $e) => $e->isTranslated() && !$e->isFuzzy()
            ));

            $row = [
                'lang' => $lang, 'total' => $result->totalEntries, 'already' => $alreadyTranslated,
                'translated' => 0, 'awaiting' => $awaitingPending,
                'pending' => $result->totalEntries - $alreadyTranslated - $awaitingPending,
                'po' => $config->poPath($lang), 'mo' => null,
                'csv' => $awaiting !== null ? (new TranslationCsv($config))->reviewPath($lang) : null,
            ];

            if ($dryRun) {
                $this->console->info("(dry-run) skipped Claude invocation for {$lang}.");
                $summaryRows[] = $row;
                continue;
            }

            if ($awaiting !== null && $autoApprove) {
                // No review wanted: take over what waits for it instead of translating it again.
                $this->mergeReviewCsv($config, $lang, $po, new TranslationCsv($config));
                $po->save($config->poPath($lang));
                (new MoCompiler($config))->compileLanguage($lang);
                $awaiting = null;
                $row['already'] += $awaitingPending;
                $row['awaiting'] = 0;
                $row['csv'] = null;
                $row['mo'] = $config->moPath($lang);
            }

            if ($row['pending'] === 0 && !$force) {
                $this->console->info("{$lang}: nothing new to translate, Claude was not invoked.");
                $summaryRows[] = $row;
                continue;
            }

            $this->ensureTerminology($config, $lang, $po);

            if ($force) {
                $this->markAllFuzzy($config->poPath($lang));
                $alreadyTranslated = 0;
                $row['already'] = 0;
                $row['pending'] = $result->totalEntries;
            }

            $this->console->step("Invoking Claude AI CLI for {$lang}...");

            $outcome = (new ClaudeTranslator($config))->translate($lang, $autoApprove, $this->sink(), awaiting: $awaiting);
            $summaryRows[] = $this->reportTranslation($config, $lang, $outcome, $autoApprove, $row);
        }

        $this->printSummary($strings, $scanner->getSkippedDynamicCount(), $pot->count(), $summaryRows);

        return 0;
    }

    /**
     * The finished rows of the language's review CSV, or null. Rows that are
     * still blank, or whose string is no longer in the source, are left out.
     */
    private function awaitingReview(Config $config, string $lang, PoFile $po): ?PoFile
    {
        $csv = new TranslationCsv($config);

        if (!$csv->exists($lang)) {
            return null;
        }

        $awaiting = PoFile::createEmpty();
        $awaiting->headers = $po->headers;

        foreach ($csv->import($lang)->entries() as $entry) {
            if (!$entry->needsTranslation() && $po->getEntry($entry->key()) !== null) {
                $awaiting->addEntry($entry);
            }
        }

        return $awaiting->count() > 0 ? $awaiting : null;
    }

    private function sink(): callable
    {
        return function (string $text): void {
            $this->console->line($text);
        };
    }

    /**
     * Prints the outcome of ClaudeTranslator::translate() for one language
     * and exports the review CSV when not auto-approving. Batches finished
     * before an error are still applied (or exported for review).
     *
     * @param array<string, mixed> $outcome
     * @param array<string, mixed> $row
     * @return array<string, mixed> the summary row
     */
    private function reportTranslation(Config $config, string $lang, array $outcome, bool $autoApprove, array $row): array
    {
        if ($outcome['error'] !== null) {
            $this->console->error("{$lang}: {$outcome['error']}");

            if (($autoApprove ? $outcome['translated'] : $outcome['awaitingReview']) === 0) {
                return $row;
            }
        }

        if (!$outcome['invoked']) {
            $this->console->info("{$lang}: nothing pending, Claude was not invoked.");

            return $row;
        }

        if (($outcome['glossaryTerms'] ?? 0) > 0) {
            $this->console->info(sprintf(
                '%s: up to %d terminology and glossary term(s) per batch.',
                $lang,
                $outcome['glossaryTerms']
            ));
        }

        $usage = $outcome['usage'] ?? ['input' => 0, 'cached' => 0, 'output' => 0, 'cost' => 0.0];

        if ($usage['input'] + $usage['output'] > 0) {
            $this->console->info(sprintf(
                '%s: Claude used %s input token(s) (%s cached) and %s output token(s)%s.',
                $lang,
                number_format($usage['input']),
                number_format($usage['cached']),
                number_format($usage['output']),
                $usage['cost'] > 0 ? sprintf(', $%.4f', $usage['cost']) : ''
            ));
        }

        foreach ($outcome['warnings'] as $warning) {
            $this->console->warn("{$lang}: {$warning}");
        }

        if ($autoApprove) {
            $this->console->success(sprintf(
                '%s: Claude translated and auto-applied %d of %d pending entrie(s) in %d batch(es) (--auto-approve, no review).',
                $lang,
                $outcome['translated'],
                $outcome['pendingBefore'],
                $outcome['batches']
            ));
            $row['translated'] = $outcome['translated'];
            $row['pending'] = $outcome['pendingBefore'] - $outcome['translated'];
            $row['mo'] = $outcome['moPath'];
        } elseif ($outcome['tempPath'] !== null) {
            $csv = new TranslationCsv($config);
            $delta = PoFile::loadFromFile($outcome['tempPath']);
            $master = PoFile::loadFromFile($config->poPath($lang));

            // The pending file kept one reference per entry; the CSV lists them all.
            foreach ($delta->entries() as $entry) {
                $entry->references = $master->getEntry($entry->key())?->references ?? $entry->references;
            }

            $csv->export($lang, $delta->entries());
            @unlink($outcome['tempPath']);

            $this->console->success(sprintf(
                '%s: Claude translated %d entrie(s), awaiting human review at %s',
                $lang,
                $outcome['awaitingReview'],
                $csv->reviewPath($lang)
            ));
            $row['awaiting'] += $outcome['awaitingReview'];
            $row['pending'] = max(0, $row['pending'] - $outcome['awaitingReview']);
            $row['csv'] = $csv->reviewPath($lang);
        }

        return $row;
    }

    /**
     * @param ScannedString[] $strings
     * @param array<int, array{lang: string, total: int, already: int, translated: int, awaiting: int, pending: int, po: string, mo: ?string, csv: ?string}> $rows
     */
    private function printSummary(array $strings, int $skippedDynamic, int $uniqueCount, array $rows, bool $react = false): void
    {
        $this->console->line('');
        $this->console->step('Summary');

        if (!$react) {
            $this->console->line(sprintf(
                '    Scanned %d string occurrence(s) -> %d unique, %d skipped (dynamic, non-literal).',
                count($strings),
                $uniqueCount,
                $skippedDynamic
            ));
        }

        $this->console->line('    Languages processed: ' . (implode(', ', array_column($rows, 'lang')) ?: '(none)'));

        $anyAwaitingReview = false;

        foreach ($rows as $row) {
            $this->console->line('');
            $this->console->line("    {$row['lang']}");
            $this->console->line("      total:              {$row['total']}");
            $this->console->line("      already translated: {$row['already']}");
            $this->console->line("      newly translated:   {$row['translated']}");

            if ($row['awaiting'] > 0) {
                $this->console->line("      awaiting review:    {$row['awaiting']}");
                $anyAwaitingReview = true;
            }

            $this->console->line("      still pending:      {$row['pending']}");
            $this->console->line("      po: {$row['po']}");

            if ($react) {
                $this->console->line('      json: ' . ($row['json'] ?? '(not written; run `compile --target=react` after review)'));
            } else {
                $this->console->line('      mo: ' . ($row['mo'] ?? '(not compiled)'));
            }

            if ($row['csv'] !== null) {
                $this->console->line("      review csv: {$row['csv']}");
            }
        }

        if ($anyAwaitingReview) {
            $this->console->line('');
            $this->console->step('Translations are awaiting human review before they are finalized.');
            $this->console->info('Open the review CSV(s) above, adjust translations as needed, then run `compile` to merge + compile.');
            $this->console->info('(Or re-run `translate --auto-approve` next time to skip the review gate entirely.)');
        }
    }

    /**
     * Manual-translation workflow, step 1's final stage: exports every
     * language's still-pending (untranslated or fuzzy) entries straight
     * from the master .po to a `.review.csv` — no Claude involved. A human
     * translator fills in the `translation` column(s), then `compile`
     * (step 2) merges the result back in.
     *
     * @param array<string, string|bool> $options
     */
    private function commandCsvExport(Config $config, array $options): int
    {
        $force = !empty($options['force']);
        $languages = $this->targetLanguages($config, $options);
        $csv = new TranslationCsv($config);
        $anyExported = false;

        foreach ($languages as $lang) {
            $poPath = $config->poPath($lang);

            if (!is_file($poPath)) {
                $this->console->warn("{$lang}: no .po file at {$poPath}, skipping. Run \"po\" first.");
                continue;
            }

            if ($csv->exists($lang) && !$force) {
                $this->console->warn(sprintf(
                    '%s: %s already exists — skipping (still awaiting compile, or pass --force to regenerate it).',
                    $lang,
                    $csv->reviewPath($lang)
                ));
                continue;
            }

            $po = PoFile::loadFromFile($poPath);
            $pending = array_values(array_filter($po->entries(), static fn (PoEntry $e) => $e->needsTranslation()));

            if ($pending === []) {
                $this->console->info("{$lang}: up to date, nothing to export.");
                continue;
            }

            $count = $csv->export($lang, $pending);
            $anyExported = true;

            $this->console->success(sprintf('%s: exported %d entrie(s) awaiting translation to %s', $lang, $count, $csv->reviewPath($lang)));
        }

        if ($anyExported) {
            $this->console->line('');
            $this->console->step('Fill in the translation column(s) in the CSV file(s) above, then run `compile` to merge + compile.');
        }

        return 0;
    }

    /**
     * Compiles every language's .po into a .mo. When a `.review.csv` exists
     * for a language (left by `translate` or `csv-export`), it is merged
     * into the master .po first — this is the only step that finalizes a
     * human-reviewed translation, folding what used to be a separate
     * `apply` command into `compile`.
     *
     * $mergeReviewed is turned off by `all`, so an unattended
     * pot->po->translate->compile run never auto-finalizes a review CSV
     * that `translate` just generated moments earlier in that same run —
     * a human still has to look at it first.
     *
     * @param array<string, string|bool> $options
     */
    private function commandCompile(Config $config, array $options, bool $mergeReviewed = true): int
    {
        $dryRun = !empty($options['dry-run']);
        $mergeReviewed = $mergeReviewed && empty($options['keep-review']);
        $languages = $this->targetLanguages($config, $options);
        $compiler = new MoCompiler($config);
        $csv = new TranslationCsv($config);

        foreach ($languages as $lang) {
            $poPath = $config->poPath($lang);

            if (!is_file($poPath)) {
                $this->console->warn("{$lang}: no .po file at {$poPath}, skipping.");
                continue;
            }

            if ($mergeReviewed && $csv->exists($lang)) {
                if ($dryRun) {
                    $this->console->info("(dry-run) would merge reviewed translations from {$csv->reviewPath($lang)} into {$poPath}");
                } else {
                    $po = PoFile::loadFromFile($poPath);
                    $this->mergeReviewCsv($config, $lang, $po, $csv);
                    $po->save($poPath);
                }
            }

            if ($dryRun) {
                $this->console->info("(dry-run) would compile {$poPath}");
                continue;
            }

            $count = $compiler->compileLanguage($lang);
            $this->console->success(sprintf(
                '%s: compiled %s (%d translated entrie(s)).',
                $lang,
                $config->moPath($lang),
                $count
            ));
        }

        return 0;
    }

    /**
     * Merges a language's review CSV into $po (the caller saves it), prints
     * placeholder warnings and deletes the CSV.
     */
    private function mergeReviewCsv(Config $config, string $lang, PoFile $po, TranslationCsv $csv): void
    {
        $csvPath = $csv->reviewPath($lang);
        $delta = $csv->import($lang);
        $translatedCount = $po->mergeTranslationsFrom($delta);
        $validator = new PlaceholderValidator();
        $warnings = [];

        if ($config->validatePlaceholders()) {
            foreach ($delta->entries() as $updated) {
                $master = $po->getEntry($updated->key());

                if ($master === null) {
                    continue;
                }

                foreach ($validator->check($master) as $warning) {
                    $warnings[] = $warning;
                }
            }
        }

        @unlink($csvPath);

        $this->console->success(sprintf('%s: merged %d translated entrie(s) from %s.', $lang, $translatedCount, $csvPath));

        foreach ($warnings as $warning) {
            $this->console->warn("{$lang}: {$warning}");
        }
    }

    /**
     * The commands for the React apps' JSON locale files (--target=react).
     * Same pipeline as PHP, on catalogs built from the JSON files; `compile`
     * writes the JSON files instead of .mo files.
     *
     * @param array<string, string|bool> $options
     */
    private function runReact(?string $command, Config $config, array $options): int
    {
        return match ($command) {
            'scan' => $this->commandReactScan($config),
            'pot' => $this->reactNotApplicable('pot'),
            'po' => $this->commandReactPo($config, $options),
            'translate' => $this->commandReactTranslate($config, $options),
            'csv-export' => $this->commandReactPo($config, $options) ?: $this->commandCsvExport($config, $options),
            'compile' => $this->commandReactCompile($config, $options),
            'terms' => $this->commandTerms($config, $options),
            'all' => $this->commandReactAll($config, $options),
            default => $this->unknownCommand((string) $command),
        };
    }

    private function reactNotApplicable(string $command): int
    {
        $this->console->info("`{$command}` has no React counterpart: en.json is the source template of each app.");

        return 0;
    }

    private function commandReactScan(Config $config): int
    {
        $catalog = new JsonLocaleCatalog($config);
        $dirs = $catalog->directories();
        $this->console->step(sprintf('Found %d React locale folder(s) with an en.json:', count($dirs)));

        foreach ($dirs as $label => $dir) {
            $this->console->line("    {$label}");
        }

        return 0;
    }

    /**
     * Builds and saves every language's catalog from the JSON files, filling
     * what the translation memory already knows.
     *
     * @param array<string, string|bool> $options
     */
    private function commandReactPo(Config $config, array $options): int
    {
        $catalog = new JsonLocaleCatalog($config);
        $this->console->step(sprintf('Reading %d React locale folder(s)...', count($catalog->directories())));

        foreach ($this->targetLanguages($config, $options) as $lang) {
            $this->buildReactCatalog($config, $catalog, $lang, !empty($options['dry-run']));
        }

        return 0;
    }

    private function buildReactCatalog(Config $config, JsonLocaleCatalog $catalog, string $lang, bool $dryRun): PoFile
    {
        $po = $catalog->build($lang);
        $filled = $catalog->prefill($po, $this->referencePo($config, $lang));

        if (!$dryRun) {
            $po->save($config->poPath($lang));
        }

        $pending = count(array_filter($po->entries(), static fn (PoEntry $e) => $e->needsTranslation()));

        $this->console->success(sprintf(
            '%s%s: %d entrie(s), %d pending%s -> %s',
            $dryRun ? '(dry-run) ' : '',
            $lang,
            $po->count(),
            $pending,
            $filled > 0 ? ", {$filled} filled from existing translations" : '',
            $config->poPath($lang)
        ));

        return $po;
    }

    private function referencePo(Config $config, string $lang): ?PoFile
    {
        $path = $config->referencePoPath($lang);

        return $path !== null && is_file($path) ? PoFile::loadFromFile($path) : null;
    }

    /**
     * @param array<string, string|bool> $options
     */
    private function commandReactTranslate(Config $config, array $options): int
    {
        $dryRun = !empty($options['dry-run']);
        $autoApprove = !empty($options['auto-approve']);
        $catalog = new JsonLocaleCatalog($config);
        $summaryRows = [];

        foreach ($this->targetLanguages($config, $options) as $lang) {
            $po = $this->buildReactCatalog($config, $catalog, $lang, $dryRun);
            $poPath = $config->poPath($lang);
            $already = count(array_filter($po->entries(), static fn (PoEntry $e) => $e->isTranslated() && !$e->isFuzzy()));
            $row = [
                'lang' => $lang, 'total' => $po->count(), 'already' => $already,
                'translated' => 0, 'awaiting' => 0, 'pending' => $po->count() - $already,
                'po' => $poPath, 'mo' => null, 'csv' => null, 'json' => null,
            ];

            if ($dryRun) {
                $this->console->info("(dry-run) skipped Claude invocation for {$lang}.");
                $summaryRows[] = $row;
                continue;
            }

            if (!empty($options['force'])) {
                $this->markAllFuzzy($poPath);
                $row['already'] = 0;
                $row['pending'] = $po->count();
            }

            $reference = $this->referencePo($config, $lang);
            $beforeBatch = static function () use ($catalog, $poPath, $reference): void {
                $current = PoFile::loadFromFile($poPath);

                if ($catalog->prefill($current, $reference) > 0) {
                    $current->save($poPath);
                }
            };
            $afterBatch = static function () use ($catalog, $poPath, $lang): void {
                $catalog->write(PoFile::loadFromFile($poPath), $lang);
            };

            $this->ensureTerminology($config, $lang, $reference ?? $po);
            $this->console->step("Invoking Claude AI CLI for {$lang} (React apps)...");
            $outcome = (new ClaudeTranslator($config))->translate($lang, $autoApprove, $this->sink(), $beforeBatch, $afterBatch);
            $row = $this->reportTranslation($config, $lang, $outcome, $autoApprove, $row);

            if ($autoApprove) {
                $written = $catalog->write(PoFile::loadFromFile($poPath), $lang);
                $row['json'] = sprintf('%d key(s) in %d file(s) updated', $written['keys'], $written['files']);
            }

            $summaryRows[] = $row;
        }

        $this->printSummary([], 0, 0, $summaryRows, react: true);

        return 0;
    }

    /**
     * Rebuilds each language's catalog from the JSON files, merges its review
     * CSV when there is one, and writes the finished translations to the JSON files.
     *
     * @param array<string, string|bool> $options
     */
    private function commandReactCompile(Config $config, array $options, bool $mergeReviewed = true): int
    {
        $dryRun = !empty($options['dry-run']);
        $catalog = new JsonLocaleCatalog($config);
        $csv = new TranslationCsv($config);

        foreach ($this->targetLanguages($config, $options) as $lang) {
            $po = $this->buildReactCatalog($config, $catalog, $lang, $dryRun);

            if ($dryRun) {
                $this->console->info("(dry-run) would write the {$catalog->jsonCode($lang)}.json files");
                continue;
            }

            if ($mergeReviewed && $csv->exists($lang)) {
                $this->mergeReviewCsv($config, $lang, $po, $csv);
                $po->save($config->poPath($lang));
            }

            $written = $catalog->write($po, $lang);
            $this->console->success(sprintf(
                '%s: wrote %d translated key(s) to %d %s.json file(s).',
                $lang,
                $written['keys'],
                $written['files'],
                $catalog->jsonCode($lang)
            ));
        }

        return 0;
    }

    /**
     * @param array<string, string|bool> $options
     */
    private function commandReactAll(Config $config, array $options): int
    {
        if (empty($options['no-claude'])) {
            $this->commandReactTranslate($config, $options);
        } else {
            $this->commandReactPo($config, $options);
            $this->console->info('Skipping Claude translation step (--no-claude).');
        }

        // As in `all`: never auto-finalize a review CSV translate just generated.
        return $this->commandReactCompile($config, $options, mergeReviewed: false);
    }

    /**
     * @param array<string, string|bool> $options
     */
    private function commandAll(Config $config, array $options): int
    {
        $this->commandPot($config, $options);
        $this->commandPo($config, $options);

        if (empty($options['no-claude'])) {
            $this->commandTranslate($config, $options);
        } else {
            $this->console->info('Skipping Claude translation step (--no-claude).');
        }

        // mergeReviewed=false: never auto-finalize a review CSV that
        // commandTranslate() may have just generated above in this same run.
        $this->commandCompile($config, $options, mergeReviewed: false);

        return 0;
    }

    /**
     * Completes each language's terminology file (approved .po first, then
     * one Claude call) and reports translated entries that do not use it.
     *
     * @param array<string, string|bool> $options
     */
    private function commandTerms(Config $config, array $options): int
    {
        $terminology = new Terminology($config);

        if ($terminology->sourceTerms() === []) {
            $this->console->warn("No terms in {$terminology->sourcePath()}");

            return 0;
        }

        foreach ($this->targetLanguages($config, $options) as $lang) {
            $po = $this->referencePo($config, $lang)
                ?? (is_file($config->poPath($lang)) ? PoFile::loadFromFile($config->poPath($lang)) : null);

            $terms = $this->ensureTerminology($config, $lang, $po, !empty($options['no-claude']) || !empty($options['dry-run']), !empty($options['dry-run']));

            if ($po !== null) {
                $this->reportTerminology($terminology, $lang, $po, $terms, !empty($options['verbose']));
            }
        }

        return 0;
    }

    /**
     * Adds the terms the language file lacks: those the approved .po already
     * has as standalone strings, then the rest translated by Claude.
     *
     * @return array<string, string[]> the language's terms, including those just added
     */
    private function ensureTerminology(Config $config, string $lang, ?PoFile $po, bool $noClaude = false, bool $dryRun = false): array
    {
        $terminology = new Terminology($config);
        $missing = $terminology->missing($lang);

        if ($missing === []) {
            return $terminology->forLanguage($lang);
        }

        $seeded = $po !== null ? $terminology->seedFrom($po, $missing) : [];
        $rest = array_diff_key($missing, $seeded);
        $translated = [];

        if ($rest !== [] && !$noClaude) {
            $this->console->step(sprintf('Translating %d terminology term(s) for %s...', count($rest), $lang));
            $result = (new ClaudeTranslator($config))->translateTerms($lang, $rest, $this->sink());
            $translated = $result['terms'];

            if ($result['error'] !== null) {
                $this->console->warn("{$lang}: terminology: {$result['error']}");
            }
        }

        if (!$dryRun && $seeded + $translated !== []) {
            $terminology->save($lang, $seeded + $translated);
        }

        $this->console->success(sprintf(
            '%s%s: terminology %s: %d term(s) from the approved .po, %d translated by Claude, %d still missing.%s',
            $dryRun ? '(dry-run) ' : '',
            $lang,
            $terminology->languagePath($lang),
            count($seeded),
            count($translated),
            count($rest) - count($translated),
            $translated !== [] ? ' Review the new terms; every later batch must use them.' : ''
        ));

        return $terminology->forLanguage($lang) + $seeded + $translated;
    }

    /**
     * @param array<string, string[]> $forms
     */
    private function reportTerminology(Terminology $terminology, string $lang, PoFile $po, array $forms, bool $verbose): void
    {
        $rows = array_filter($terminology->audit($po, $forms), static fn (array $r) => $r['mismatches'] !== []);

        if ($rows === []) {
            $this->console->info("{$lang}: every translated entry uses the terminology.");

            return;
        }

        uasort($rows, static fn (array $a, array $b) => count($b['mismatches']) <=> count($a['mismatches']));
        $this->console->step(sprintf('%s: %d term(s) translated differently in some entries:', $lang, count($rows)));

        foreach ($rows as $term => $row) {
            $this->console->line(sprintf('    %s = %s: %d of %d', $term, $forms[$term][0], count($row['mismatches']), $row['uses']));

            foreach (array_slice($row['mismatches'], 0, $verbose ? PHP_INT_MAX : 2) as $entry) {
                $this->console->line(sprintf('      %s => %s', $this->oneLine($entry->msgid), $this->oneLine($entry->msgstr[0])));
            }
        }

        $this->console->info('An entry can differ for a good reason (an inflected form, another meaning). Fix the wrong ones in the .po, or add accepted variants as a list in the language file.');
    }

    private function oneLine(string $text): string
    {
        $text = (string) preg_replace('/\s+/', ' ', $text);

        return mb_strlen($text) > 80 ? mb_substr($text, 0, 77) . '...' : $text;
    }

    private function commandHelp(): int
    {
        $this->console->line(<<<'TXT'
            LA24 I18n Translator — WordPress plugin translation automation

            Usage:
              php tools/i18n-translator/bin/translate <command> [options]

            Commands:
              scan        Scan the plugin source and report translatable strings found.
              pot         Scan and (re)generate the .pot template.
              po          pot, then (re)generate/merge every language's .po file.
              translate   po, then ask Claude AI CLI to fill in pending translations.
                          Exports the result to a "{po file}.review.csv" spreadsheet for
                          human review unless --auto-approve is given (see below).
                          Finished rows of a CSV that still waits are not translated again.
              csv-export  Export every language's still-pending (untranslated/fuzzy)
                          entries straight from the master .po to a "{po file}.review.csv"
                          spreadsheet, without asking Claude. Used for fully manual
                          translation (no Claude account needed).
              compile     For each language, if a "{po file}.review.csv" exists (left by
                          `translate` or `csv-export`), merge the reviewed/filled-in
                          translations into the master .po first (this is the only command
                          that finalizes a reviewed translation) and delete the CSV, then
                          compile every language's .po file into a .mo file.
              all         Run pot -> po -> translate -> compile in sequence (translate
                          still stops for review unless --auto-approve is given; the final
                          compile never auto-merges a CSV translate just generated in the
                          same run — review it and run `compile` again separately).
              terms       Complete each language's terminology file (tools/i18n-translator/
                          terminology/{lang}.json) from the approved .po, ask Claude for the
                          rest, and list translated entries that do not use it. `translate`
                          completes the file on its own; run this to review consistency.
              help        Show this message.

            Options:
              --config=PATH        Config file to use (default: tools/i18n-translator/config.php)
              --plugin-path=PATH   Override the scanned plugin root
              --text-domain=NAME   Override the text domain
              --languages=PATH     Override the languages.txt path
              --output-dir=PATH    Override the languages/ output directory
              --lang=xx,yy         Restrict to specific language code(s), comma separated
              --target=react       Work on the React apps' JSON locale files (src/**/locales/*.json)
                                   instead of the PHP strings. Catalogs are kept in languages/react/;
                                   `compile` writes {lang}.json next to each en.json. Run it after the
                                   PHP target so the PHP translations serve as glossary and memory.
              --batch-size=N       (translate) Pending entries per Claude invocation (config: translate_batch_size)
              --max-batches=N      (translate) Stop after N batches per language; run again to continue
              --force              (translate) Re-translate every entry, including already-translated ones
              --auto-approve       (translate/all) Skip human review and finalize immediately
              --force              (csv-export) Regenerate the CSV even if one is already awaiting compile
              --mode=inline|file   (translate) inline: strings in the prompt, JSON answer, no tools
                                   (default, config: claude_mode); file: Claude edits the pending .po
              --keep-review        (compile) Leave a review CSV alone and compile the .po as it is
              --no-claude          (all, terms) Skip the Claude translation step
              --verbose            (terms) List every entry that does not use the terminology
              --dry-run            Print what would happen without writing files or invoking Claude

            Typical AI-assisted review workflow:
              composer translate          # scan, generate .po, ask Claude, export review CSV
              # ... open the CSV in a spreadsheet, review/edit translations ...
              composer translate-compile  # merge the reviewed CSV into .po, compile .mo

            Typical fully-manual workflow (no Claude account needed):
              composer translate-manual   # scan, generate .po, export review CSV
              # ... open the CSV in a spreadsheet, fill in translations ...
              composer translate-compile  # merge the CSV into .po, compile .mo
            TXT);

        return 0;
    }

    private function unknownCommand(string $command): int
    {
        $this->console->error("Unknown command: {$command}");
        $this->commandHelp();

        return 1;
    }

    private function ensurePot(Config $config, bool $dryRun): PoFile
    {
        $strings = (new PluginScanner($config))->scan();
        $pot = (new PotGenerator($config))->generate($strings);

        if (!$dryRun) {
            $pot->save($config->potPath());
        }

        return $pot;
    }

    private function reportMerge(string $lang, PoMergeResult $result, bool $dryRun): void
    {
        if (!$result->changed) {
            $this->console->info("{$lang}: up to date ({$result->totalEntries} entries), no changes.");

            return;
        }

        $this->console->success(sprintf(
            '%s%s: %d new, %d kept, %d obsolete, %d excluded (%d total).',
            $dryRun ? '(dry-run) ' : '',
            $lang,
            $result->newEntries,
            $result->keptEntries,
            $result->obsoleteEntries,
            $result->excludedEntries,
            $result->totalEntries
        ));
    }

    private function markAllFuzzy(string $poPath): void
    {
        if (!is_file($poPath)) {
            return;
        }

        $po = PoFile::loadFromFile($poPath);

        foreach ($po->entries() as $entry) {
            if ($entry->isTranslated()) {
                $entry->setFuzzy(true);
            }
        }

        $po->save($poPath);
    }
}
