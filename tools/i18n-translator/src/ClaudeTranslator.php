<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

use LoyalAxis\I18nTranslator\Exceptions\TranslatorException;

/**
 * Invokes the Claude AI CLI to fill in a language's pending (untranslated
 * or fuzzy) entries, while keeping token usage down, the master .po safe
 * from a bad edit, and a human in the loop before anything is finalized.
 *
 * Only the entries that need work are written to a small "*.pending.po"
 * delta file; already-translated entries never reach the model. How Claude
 * fills that file depends on `claude_mode`:
 *  - "inline" (default): the pending strings are sent in the prompt as
 *    compact JSON lines, grouped by source folder, and Claude answers with a
 *    JSON object of translations in a single turn — no tools, no MCP
 *    servers, a short static system prompt and a neutral working directory,
 *    so neither the Claude Code system prompt nor CLAUDE.md is paid for.
 *    The tool writes the answers into the delta file itself.
 *  - "file": Claude edits the delta file with its file tools and may Grep
 *    the master .po (the original behavior).
 * Either way each batch gets only the curated terms ({@see Terminology}) and
 * approved glossary entries ({@see TermGlossary}) its strings contain.
 *
 * Split into two steps so a human can review in between:
 *  - {@see requestTranslation()} asks Claude to fill in the delta file. The
 *    `translate` CLI command then exports that delta to a `.review.csv` for
 *    a human to inspect/edit in a spreadsheet — see {@see TranslationCsv}.
 *  - {@see finalize()} merges a reviewed delta file back into the master
 *    .po (a deterministic, per-key copy — Claude's output never touches
 *    the master file directly) and compiles the .mo. Used directly by
 *    `--auto-approve`; the normal reviewed-CSV path merges via
 *    {@see PoFile::mergeTranslationsFrom()} instead (see `compile`).
 *
 * {@see translate()} is a convenience wrapper that chains both steps only
 * when explicitly told to skip review (`$autoApprove`), for CI/bulk use. It
 * splits a large backlog (a new language) into batches of
 * `translate_batch_size` entries, one Claude invocation each.
 */
final class ClaudeTranslator
{
    private const TASK_STRINGS = 'Strings to translate (%d):';

    private const TASK_TERMS = 'Glossary terms to translate (%d). Every string of the product will be required to use '
        . 'these translations, so give the form that works both as a UI label and inside a sentence. "x" gives the meaning:';

    public function __construct(
        private readonly Config $config,
        private readonly ProcessRunner $processRunner = new ProcessRunner(),
        private readonly PlaceholderValidator $validator = new PlaceholderValidator()
    ) {
    }

    /**
     * Asks Claude to translate the pending entries for a language and
     * leaves the result at "{po file}.pending.po" for review — it does
     * NOT touch the master .po or the .mo file. $limit caps how many pending
     * entries are sent (0 = all); entries whose key is in $skipKeys are not.
     * $runDelta holds the translations of earlier batches of the same run
     * that are not in the master .po yet; they feed the glossary.
     *
     * @param array<string, true> $skipKeys
     * @return array{
     *     invoked: bool,
     *     pendingTotal: int,
     *     pendingBefore: int,
     *     awaitingReview: int,
     *     tempPath: ?string,
     *     glossaryTerms: int,
     *     warnings: string[],
     *     error: ?string,
     *     rateLimitResetsAt: ?int,
     *     usage: array{input: int, cached: int, output: int, cost: float}
     * }
     */
    public function requestTranslation(string $languageCode, ?callable $outputSink = null, int $limit = 0, array $skipKeys = [], ?PoFile $runDelta = null): array
    {
        $poPath = $this->config->poPath($languageCode);

        if (!is_file($poPath)) {
            return $this->requestResult(error: "PO file not found: {$poPath}");
        }

        $po = PoFile::loadFromFile($poPath);
        $pendingEntries = array_values(array_filter(
            $po->entries(),
            static fn (PoEntry $e) => $e->needsTranslation() && !isset($skipKeys[$e->key()])
        ));
        $pendingTotal = count($pendingEntries);

        if ($pendingEntries === []) {
            return $this->requestResult();
        }

        // Batches follow source folders, so one batch shares context and terms.
        $pendingEntries = $this->sortedByFolder($pendingEntries);

        if ($limit > 0) {
            $pendingEntries = array_slice($pendingEntries, 0, $limit);
        }

        $pendingKeys = array_map(static fn (PoEntry $e) => $e->key(), $pendingEntries);

        if ($this->config->backupBeforeTranslate()) {
            $backupPath = $poPath . '.bak';

            if (!copy($poPath, $backupPath)) {
                throw new TranslatorException("Unable to create backup: {$backupPath}");
            }
        }

        $tempPath = $poPath . '.pending.po';
        $delta = $this->buildPendingFile($po, $pendingEntries);
        $delta->save($tempPath);

        $terminology = new Terminology($this->config);
        $terms = $terminology->occurringIn($terminology->forLanguage($languageCode), $this->sourceText($pendingEntries));

        // Approved translations of related strings, narrowed to the phrases
        // this batch contains, so Claude reuses them instead of searching.
        $glossary = new TermGlossary($this->config);
        $glossaryTerms = $this->config->glossaryEnabled()
            ? $glossary->selectRelevant(
                $this->glossaryFor($languageCode, $glossary, $po, $runDelta),
                $pendingEntries,
                $this->config->glossaryMaxTerms(),
                array_keys($terms)
            )
            : [];

        $run = $this->config->claudeMode() === 'inline'
            ? $this->runInline($languageCode, $delta, $tempPath, $terms, $glossaryTerms, $outputSink, $runDelta)
            : $this->runFileMode($languageCode, $poPath, $tempPath, count($pendingEntries), $glossary->format($this->preferredForms($terms) + $glossaryTerms), $outputSink);

        $warnings = [];

        if ($run['error'] !== null) {
            // The CLI can fail after the file is already written (e.g. a usage
            // limit hit on the closing message); a complete file is still used.
            if (!$this->isComplete($tempPath, $pendingKeys)) {
                return $this->requestResult(
                    invoked: true,
                    pendingTotal: $pendingTotal,
                    pendingBefore: count($pendingEntries),
                    error: $run['error'],
                    rateLimitResetsAt: $run['resetsAt'],
                    usage: $run['usage']
                );
            }

            $warnings[] = $run['error'] . '; the pending file was already complete and is used.';
        }

        if (!is_file($tempPath)) {
            return $this->requestResult(
                invoked: true,
                pendingTotal: $pendingTotal,
                pendingBefore: count($pendingEntries),
                error: "Claude did not leave the expected pending-translation file behind: {$tempPath}",
                usage: $run['usage']
            );
        }

        $translatedDelta = PoFile::loadFromFile($tempPath);
        $updatedKeys = array_map(static fn (PoEntry $e) => $e->key(), $translatedDelta->entries());
        $missingKeys = array_diff($pendingKeys, $updatedKeys);

        if ($missingKeys !== []) {
            return $this->requestResult(
                invoked: true,
                pendingTotal: $pendingTotal,
                pendingBefore: count($pendingEntries),
                error: sprintf(
                    'Claude\'s output is missing %d of %d pending entrie(s); left "%s" for inspection, master .po untouched.',
                    count($missingKeys),
                    count($pendingKeys),
                    $tempPath
                ),
                usage: $run['usage']
            );
        }

        // The entries can all still be present as keys yet remain empty or
        // fuzzy — i.e. Claude exited 0 without actually translating (e.g. a
        // denied Write tool call, or ids missing from an inline answer).
        // Treat that as a failure rather than reporting "awaiting review" for
        // a file that has nothing to review.
        $stillPending = array_values(array_filter(
            $translatedDelta->entries(),
            static fn (PoEntry $e) => $e->needsTranslation()
        ));

        if ($stillPending !== []) {
            return $this->requestResult(
                invoked: true,
                pendingTotal: $pendingTotal,
                pendingBefore: count($pendingEntries),
                tempPath: $tempPath,
                error: sprintf(
                    'Claude ran but left %d of %d entrie(s) untranslated (msgstr still empty or fuzzy) in "%s". Master .po untouched.',
                    count($stillPending),
                    count($pendingKeys),
                    $tempPath
                ),
                usage: $run['usage']
            );
        }

        $unusedTerms = [];

        foreach ($translatedDelta->entries() as $entry) {
            if ($this->config->validatePlaceholders()) {
                array_push($warnings, ...$this->validator->check($entry));
            }

            foreach ($terminology->unusedIn($entry, $terms) as $term) {
                $unusedTerms[$term][] = $entry->msgid;
            }
        }

        foreach ($unusedTerms as $term => $msgids) {
            $warnings[] = sprintf(
                'term "%s" = "%s" is not used in %d translation(s), e.g. for: %s',
                $term,
                $terms[$term][0],
                count($msgids),
                mb_strimwidth((string) preg_replace('/\s+/', ' ', trim($msgids[0])), 0, 70, '...')
            );
        }

        return $this->requestResult(
            invoked: true,
            pendingTotal: $pendingTotal,
            pendingBefore: count($pendingEntries),
            awaitingReview: count($pendingEntries),
            tempPath: $tempPath,
            glossaryTerms: count($glossaryTerms) + count($terms),
            warnings: array_merge($warnings, $run['warnings']),
            usage: $run['usage']
        );
    }

    /**
     * Translates curated glossary terms (term => meaning) in one inline call,
     * for {@see Terminology}'s language file. Terms Claude did not answer are
     * left out of the result.
     *
     * @param array<string, string> $terms
     * @return array{terms: array<string, string[]>, error: ?string, usage: array{input: int, cached: int, output: int, cost: float}}
     */
    public function translateTerms(string $languageCode, array $terms, ?callable $outputSink = null): array
    {
        $groups = [];

        foreach ($terms as $term => $note) {
            $entry = PoEntry::fromSingular($term);
            $entry->extractedComments = $note !== '' ? [$note] : [];
            $groups[] = [$entry];
        }

        $asked = $this->askInline($languageCode, $groups, [], [], self::TASK_TERMS, $outputSink);
        $translated = [];

        foreach ($groups as [$entry]) {
            if ($entry->isTranslated()) {
                $translated[$entry->msgid] = [trim($entry->msgstr[0])];
            }
        }

        return ['terms' => $translated, 'error' => $asked['error'], 'usage' => $asked['usage']];
    }

    /**
     * Merges an already-translated delta file at "{po file}.pending.po"
     * back into the master .po, compiles the .mo, and deletes the delta
     * file. Only used by the `--auto-approve` path, which skips the CSV
     * review gate entirely and finalizes whatever Claude produced.
     *
     * @return array{applied: bool, translated: int, warnings: string[], error: ?string, moPath: ?string}
     */
    public function finalize(string $languageCode): array
    {
        $poPath = $this->config->poPath($languageCode);
        $tempPath = $poPath . '.pending.po';

        if (!is_file($tempPath)) {
            return $this->finalizeResult(error: "No reviewed pending file found for {$languageCode}: {$tempPath}");
        }

        if (!is_file($poPath)) {
            return $this->finalizeResult(error: "PO file not found: {$poPath}");
        }

        $po = PoFile::loadFromFile($poPath);
        $reviewed = PoFile::loadFromFile($tempPath);

        $translatedCount = $po->mergeTranslationsFrom($reviewed);

        $warnings = [];

        if ($this->config->validatePlaceholders()) {
            foreach ($reviewed->entries() as $updated) {
                $entry = $po->getEntry($updated->key());

                if ($entry === null) {
                    continue;
                }

                foreach ($this->validator->check($entry) as $warning) {
                    $warnings[] = $warning;
                }
            }
        }

        $po->save($poPath);
        @unlink($tempPath);

        $moPath = null;

        if ($this->config->compileMo()) {
            try {
                (new MoCompiler($this->config))->compileLanguage($languageCode);
                $moPath = $this->config->moPath($languageCode);
            } catch (\Throwable $e) {
                $warnings[] = 'Translations saved, but compiling the .mo file failed: ' . $e->getMessage();
            }
        }

        return $this->finalizeResult(applied: true, translated: $translatedCount, warnings: $warnings, moPath: $moPath);
    }

    /**
     * Convenience wrapper chaining requestTranslation() + finalize(), one
     * batch of `translate_batch_size` pending entries at a time until none
     * are left. Only pass $autoApprove = true for trusted/CI use — it skips
     * the human review gate entirely and finalizes each batch as soon as
     * Claude returns it, so an interrupted run keeps the batches already
     * done. Without it, the batches are collected into one
     * "{po file}.pending.po" for review, and each batch sees the terms of the
     * batches before it.
     *
     * $beforeBatch runs before each batch is selected (e.g. to prefill
     * entries from a translation memory and save the .po); $afterBatch runs
     * after each auto-approved batch is merged.
     *
     * $awaiting holds finished translations of an earlier run that still wait
     * for review: they are not sent again and are kept in the result.
     *
     * @return array{
     *     invoked: bool,
     *     pendingBefore: int,
     *     awaitingReview: int,
     *     tempPath: ?string,
     *     glossaryTerms: int,
     *     batches: int,
     *     applied: bool,
     *     translated: int,
     *     warnings: string[],
     *     error: ?string,
     *     moPath: ?string,
     *     usage: array{input: int, cached: int, output: int, cost: float}
     * }
     */
    public function translate(
        string $languageCode,
        bool $autoApprove = false,
        ?callable $outputSink = null,
        ?callable $beforeBatch = null,
        ?callable $afterBatch = null,
        ?PoFile $awaiting = null
    ): array {
        $batchSize = $this->config->translateBatchSize();
        $tempPath = $this->config->poPath($languageCode) . '.pending.po';
        $combined = $awaiting;
        $skipKeys = array_fill_keys(array_map(static fn (PoEntry $e) => $e->key(), $awaiting?->entries() ?? []), true);
        $outcome = [
            'invoked' => false, 'pendingBefore' => 0, 'awaitingReview' => 0, 'tempPath' => null,
            'glossaryTerms' => 0, 'batches' => 0, 'applied' => false, 'translated' => 0,
            'warnings' => [], 'error' => null, 'moPath' => null, 'usage' => self::noUsage(),
        ];

        while (true) {
            if ($beforeBatch !== null) {
                $beforeBatch();
            }

            $request = $this->requestTranslation($languageCode, $outputSink, $batchSize, $skipKeys, $combined);

            if ($outcome['batches'] === 0 && $outcome['pendingBefore'] === 0) {
                $outcome['pendingBefore'] = $request['pendingTotal'];
            }

            $outcome['invoked'] = $outcome['invoked'] || $request['invoked'];
            $outcome['glossaryTerms'] = max($outcome['glossaryTerms'], $request['glossaryTerms']);
            $outcome['warnings'] = array_merge($outcome['warnings'], $request['warnings']);
            $outcome['usage'] = self::addUsage($outcome['usage'], $request['usage']);

            if ($request['error'] !== null && $this->waitForRateLimit($request['rateLimitResetsAt'], $outputSink)) {
                continue;
            }

            if ($request['error'] !== null) {
                $outcome['error'] = $request['error'];
                break;
            }

            if ($request['awaitingReview'] === 0) {
                break;
            }

            $outcome['batches']++;
            $left = $request['pendingTotal'] - $request['pendingBefore'];

            if ($autoApprove) {
                $finalize = $this->finalize($languageCode);
                $outcome['applied'] = $outcome['applied'] || $finalize['applied'];
                $outcome['translated'] += $finalize['translated'];
                $outcome['warnings'] = array_merge($outcome['warnings'], $finalize['warnings']);
                $outcome['moPath'] = $finalize['moPath'] ?? $outcome['moPath'];

                if ($finalize['error'] !== null) {
                    $outcome['error'] = $finalize['error'];
                    break;
                }

                if ($afterBatch !== null) {
                    $afterBatch();
                }
            } else {
                $delta = PoFile::loadFromFile($request['tempPath']);

                if ($combined === null) {
                    $combined = PoFile::createEmpty();
                    $combined->headers = $delta->headers;
                }

                foreach ($delta->entries() as $entry) {
                    $combined->addEntry($entry);
                    $skipKeys[$entry->key()] = true;
                }

                $outcome['awaitingReview'] += $delta->count();
            }

            if ($outputSink !== null && ($left > 0 || $outcome['batches'] > 1)) {
                $outputSink(sprintf('Batch %d done (%d entrie(s)), %d still pending.', $outcome['batches'], $request['pendingBefore'], $left));
            }

            $maxBatches = $this->config->translateMaxBatches();

            if ($batchSize === 0 || $left <= 0 || ($maxBatches > 0 && $outcome['batches'] >= $maxBatches)) {
                break;
            }
        }

        if ($combined !== null && $outcome['awaitingReview'] > 0) {
            $combined->save($tempPath);
            $outcome['tempPath'] = $tempPath;
        }

        return $outcome;
    }

    /**
     * Inline mode: fills $delta from Claude's JSON answer and saves it to
     * $tempPath. Entries with the same source text (when `dedupe_by_source`
     * is on) are sent once, and those already translated earlier in this run
     * are not sent at all.
     *
     * @param array<string, string[]> $terms
     * @param array<string, string>   $glossaryTerms
     * @return array{error: ?string, resetsAt: ?int, usage: array{input: int, cached: int, output: int, cost: float}, warnings: string[]}
     */
    private function runInline(string $languageCode, PoFile $delta, string $tempPath, array $terms, array $glossaryTerms, ?callable $outputSink, ?PoFile $runDelta): array
    {
        $groups = [];

        foreach ($delta->entries() as $entry) {
            $groups[$this->unitKey($entry)][] = $entry;
        }

        if ($this->config->dedupeBySource()) {
            foreach ($runDelta?->entries() ?? [] as $done) {
                $key = $this->unitKey($done);

                if (isset($groups[$key]) && $done->isTranslated() && !$done->isFuzzy()) {
                    foreach ($groups[$key] as $entry) {
                        $entry->msgstr = $done->msgstr;
                        $entry->setFuzzy(false);
                    }

                    unset($groups[$key]);
                }
            }
        }

        $asked = $groups === []
            ? ['error' => null, 'resetsAt' => null, 'usage' => self::noUsage(), 'warnings' => []]
            : $this->askInline($languageCode, array_values($groups), $terms, $glossaryTerms, self::TASK_STRINGS, $outputSink);

        $delta->save($tempPath);

        return $asked;
    }

    /**
     * Sends the first entry of each group, fills every entry of the group
     * from the answer, and asks once more for the ids the answer lacked.
     *
     * @param array<int, PoEntry[]>   $groups
     * @param array<string, string[]> $terms
     * @param array<string, string>   $glossaryTerms
     * @return array{error: ?string, resetsAt: ?int, usage: array{input: int, cached: int, output: int, cost: float}, warnings: string[]}
     */
    private function askInline(string $languageCode, array $groups, array $terms, array $glossaryTerms, string $task, ?callable $outputSink): array
    {
        $usage = self::noUsage();
        $warnings = [];
        $error = null;
        $resetsAt = null;

        for ($attempt = 1; $attempt <= 2 && $groups !== []; $attempt++) {
            if ($attempt > 1 && $outputSink !== null) {
                $outputSink(sprintf('    Asking again for %d string(s) missing from the answer.', count($groups)));
            }

            $call = $this->callInline($this->inlinePrompt($languageCode, $groups, $terms, $glossaryTerms, $task), $outputSink);
            $usage = self::addUsage($usage, $call['usage']);
            $error = $call['error'];
            $resetsAt = $call['resetsAt'];

            if ($call['text'] === null) {
                break;
            }

            if ($error !== null) {
                $warnings[] = $error . '; its answer is used.';
                $error = null;
            }

            $answers = $this->parseAnswers($call['text']);
            $left = [];

            foreach ($groups as $i => $group) {
                $forms = $this->acceptedForms($answers[(string) ($i + 1)] ?? null, $group[0]);

                if ($forms === null) {
                    $left[] = $group;
                    continue;
                }

                foreach ($group as $entry) {
                    $entry->msgstr = $this->withSourceWhitespace($entry, $forms);
                    $entry->setFuzzy(false);
                }
            }

            $groups = $left;
        }

        return ['error' => $error, 'resetsAt' => $resetsAt, 'usage' => $usage, 'warnings' => $warnings];
    }

    /**
     * One tool-less Claude call. The static system prompt comes from a file
     * (an argument would be mangled by a .cmd shim, see ProcessRunner), and
     * the working directory is the OS temp dir so no CLAUDE.md is loaded.
     *
     * @return array{text: ?string, error: ?string, resetsAt: ?int, usage: array{input: int, cached: int, output: int, cost: float}}
     */
    private function callInline(string $prompt, ?callable $outputSink): array
    {
        $systemPrompt = $this->config->inlineSystemPrompt();

        if (!is_file($systemPrompt)) {
            throw new TranslatorException("System prompt not found: {$systemPrompt}");
        }

        $command = array_merge(
            [$this->config->claudeCommand(), '-p', '--tools', '', '--strict-mcp-config', '--no-session-persistence', '--system-prompt-file', $systemPrompt],
            $this->config->claudeInlineArgs()
        );

        $renderer = null;
        $onOutput = null;

        if ($outputSink !== null && $this->config->claudeStream()) {
            $command = array_merge($command, ['--output-format', 'stream-json', '--verbose']);
            $renderer = new ClaudeStreamRenderer($outputSink, showText: false);
            $onOutput = $this->streamHandler($renderer, $outputSink);
        } else {
            $command = array_merge($command, ['--output-format', 'json']);
        }

        $result = $this->processRunner->run($command, sys_get_temp_dir(), $this->config->claudeTimeout(), $prompt, $onOutput);
        $renderer?->flush();

        $event = $this->resultEvent($result->stdout);
        $usage = self::usageOf($event);
        $text = is_array($event) && empty($event['is_error']) && is_string($event['result'] ?? null) ? $event['result'] : null;

        if ($result->isSuccessful() && $text !== null) {
            return ['text' => $text, 'error' => null, 'resetsAt' => null, 'usage' => $usage];
        }

        [$error, $resetsAt] = $this->describeFailure($result);

        return ['text' => $text, 'error' => $error, 'resetsAt' => $resetsAt, 'usage' => $usage];
    }

    /**
     * File mode: Claude edits $tempPath itself with its file tools.
     *
     * @return array{error: ?string, resetsAt: ?int, usage: array{input: int, cached: int, output: int, cost: float}, warnings: string[]}
     */
    private function runFileMode(string $languageCode, string $poPath, string $tempPath, int $pendingCount, string $glossaryBlock, ?callable $outputSink): array
    {
        $prompt = $this->buildPrompt($languageCode, $poPath, $tempPath, $pendingCount, $glossaryBlock);
        // The prompt is piped via STDIN rather than passed as a command-line
        // argument — see ProcessRunner for why (a .cmd shim + embedded
        // newlines do not mix safely on Windows).
        $command = array_merge([$this->config->claudeCommand(), '-p'], $this->config->claudeArgs());

        // When a sink is provided and streaming is enabled, ask the CLI for
        // newline-delimited JSON events and render them live; otherwise fall
        // back to the buffered plain-text invocation.
        $renderer = null;
        $onOutput = null;

        if ($outputSink !== null && $this->config->claudeStream()) {
            $command = array_merge($command, ['--output-format', 'stream-json', '--verbose']);
            $renderer = new ClaudeStreamRenderer($outputSink);
            $onOutput = $this->streamHandler($renderer, $outputSink);
        }

        $result = $this->processRunner->run($command, $this->config->pluginPath(), $this->config->claudeTimeout(), $prompt, $onOutput);
        $renderer?->flush();

        $usage = self::usageOf($this->resultEvent($result->stdout));

        if ($result->isSuccessful()) {
            return ['error' => null, 'resetsAt' => null, 'usage' => $usage, 'warnings' => []];
        }

        [$error, $resetsAt] = $this->describeFailure($result);

        return ['error' => $error, 'resetsAt' => $resetsAt, 'usage' => $usage, 'warnings' => []];
    }

    private function streamHandler(ClaudeStreamRenderer $renderer, callable $outputSink): \Closure
    {
        return static function (string $chunk, bool $isStderr) use ($renderer, $outputSink): void {
            if ($isStderr) {
                $text = rtrim($chunk);

                if ($text !== '') {
                    $outputSink($text);
                }

                return;
            }

            $renderer->feed($chunk);
        };
    }

    /**
     * @return array{0: string, 1: ?int} the error message and, for a usage limit, its reset time
     */
    private function describeFailure(ProcessResult $result): array
    {
        $resetsAt = $this->rateLimitResetsAt($result->stdout . "\n" . $result->stderr);

        if ($result->timedOut) {
            return [sprintf('Claude CLI timed out after %ds', $this->config->claudeTimeout()), null];
        }

        if ($resetsAt !== null) {
            return [sprintf('Claude CLI exited with code %d: usage limit reached, resets at %s', $result->exitCode, date('Y-m-d H:i', $resetsAt)), $resetsAt];
        }

        if ($result->exitCode === 0) {
            return ['Claude CLI returned no usable answer: ' . $this->failureText($result), null];
        }

        return [sprintf('Claude CLI exited with code %d: %s', $result->exitCode, $this->failureText($result)), null];
    }

    /**
     * The user message of an inline call: language, the terms this batch
     * needs, then one JSON line per string under a "## folder" heading.
     *
     * @param array<int, PoEntry[]>   $groups
     * @param array<string, string[]> $terms
     * @param array<string, string>   $glossaryTerms
     */
    private function inlinePrompt(string $languageCode, array $groups, array $terms, array $glossaryTerms, string $task): string
    {
        $templatePath = $this->config->inlinePromptTemplate();
        $template = file_get_contents($templatePath);

        if ($template === false) {
            throw new TranslatorException("Prompt template not found: {$templatePath}");
        }

        $lines = [];
        $currentFolder = null;

        foreach ($groups as $i => $group) {
            $entry = $group[0];
            $folder = $this->folderOf($entry);

            if ($folder !== '' && $folder !== $currentFolder) {
                $lines[] = '## ' . $folder;
                $currentFolder = $folder;
            }

            $line = ['id' => $i + 1, 't' => $entry->msgid];

            if ($entry->isPlural()) {
                $line['p'] = $entry->msgidPlural;
                $line['n'] = max(1, count($entry->msgstr));
            }

            if ($entry->context !== null) {
                $line['c'] = $this->contextHint($entry->context, $folder);
            }

            if ($entry->extractedComments !== []) {
                $line['x'] = implode(' ', $entry->extractedComments);
            }

            $lines[] = (string) json_encode($line, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        }

        return strtr($template, [
            '{{LANGUAGE_CODE}}' => $languageCode,
            '{{LANGUAGE_NAME}}' => LanguageNames::forCode($languageCode),
            '{{PLURAL_FORMS}}' => PluralForms::forLanguage($languageCode),
            '{{TERMINOLOGY}}' => $this->terminologyBlock($terms, $glossaryTerms),
            '{{TASK}}' => sprintf($task, count($groups)),
            '{{STRINGS}}' => implode("\n", $lines),
        ]);
    }

    /**
     * @param array<string, string[]> $terms
     * @param array<string, string>   $glossaryTerms
     */
    private function terminologyBlock(array $terms, array $glossaryTerms): string
    {
        $block = '';

        if ($terms !== []) {
            $notes = (new Terminology($this->config))->sourceTerms();
            $block .= "\nRequired terms:\n";

            foreach ($terms as $term => $forms) {
                $note = $notes[$term] ?? '';
                $block .= $term . ' = ' . implode(' / ', $forms) . ($note !== '' ? " — {$note}" : '') . "\n";
            }
        }

        if ($glossaryTerms !== []) {
            $block .= "\nApproved translations:\n";

            foreach ($glossaryTerms as $source => $translation) {
                $block .= $source . ' = ' . $translation . "\n";
            }
        }

        return $block;
    }

    /**
     * id => translation (string, or list of plural forms) from Claude's
     * answer. Falls back to reading "id": value pairs one by one when the
     * answer is not one valid JSON object (prose around it, cut off).
     *
     * @return array<string, mixed>
     */
    private function parseAnswers(string $text): array
    {
        $text = trim((string) preg_replace('/^```[a-z]*\s*|\s*```$/i', '', trim($text)));
        $start = strpos($text, '{');
        $end = strrpos($text, '}');

        if ($start !== false && $end !== false && $end > $start) {
            $data = json_decode(substr($text, $start, $end - $start + 1), true);

            if (is_array($data)) {
                return array_combine(array_map('strval', array_keys($data)), array_values($data));
            }
        }

        $string = '"(?:[^"\\\\]|\\\\.)*"';
        $answers = [];

        if (preg_match_all('/"(\d+)"\s*:\s*(' . $string . '|\[\s*(?:' . $string . '\s*,?\s*)*\])/s', $text, $matches, PREG_SET_ORDER)) {
            foreach ($matches as $match) {
                $value = json_decode($match[2], true);

                if ($value !== null) {
                    $answers[$match[1]] = $value;
                }
            }
        }

        return $answers;
    }

    /**
     * The msgstr values an answer gives for $entry, or null when it is
     * missing, empty, or has the wrong number of plural forms.
     *
     * @return string[]|null
     */
    private function acceptedForms(mixed $answer, PoEntry $entry): ?array
    {
        $forms = is_array($answer) ? array_values($answer) : [$answer];
        $expected = $entry->isPlural() ? max(1, count($entry->msgstr)) : 1;

        if (count($forms) !== $expected) {
            return null;
        }

        foreach ($forms as $form) {
            if (!is_string($form) || trim($form) === '') {
                return null;
            }
        }

        return $forms;
    }

    /**
     * Restores leading/trailing whitespace of the English text that a
     * translation dropped; the code joins such strings to other fragments.
     *
     * @param string[] $forms
     * @return string[]
     */
    private function withSourceWhitespace(PoEntry $entry, array $forms): array
    {
        foreach ($forms as $i => $form) {
            $source = $i === 0 ? $entry->msgid : ($entry->msgidPlural ?? $entry->msgid);

            if (preg_match('/^\s+/', $source, $m) && !preg_match('/^\s/', $form)) {
                $form = $m[0] . $form;
            }

            if (preg_match('/\s+$/', $source, $m) && !preg_match('/\s$/', $form)) {
                $form .= $m[0];
            }

            $forms[$i] = $form;
        }

        return $forms;
    }

    /** The key under which entries share one translation within a batch. */
    private function unitKey(PoEntry $entry): string
    {
        $parts = [$entry->msgid, $entry->msgidPlural ?? '', implode("\n", $entry->extractedComments)];

        if (!$this->config->dedupeBySource()) {
            $parts[] = $entry->key();
        }

        return implode("\x04", $parts);
    }

    /**
     * The source folder of an entry's first reference, cut to three levels
     * ("includes/plugins/support", "src/plugins/Kanban"); '' without one.
     */
    private function folderOf(PoEntry $entry): string
    {
        $reference = $entry->references[0] ?? '';

        if ($reference === '') {
            return '';
        }

        $path = str_replace('\\', '/', (string) preg_replace('/:\d+$/', '', $reference));
        $segments = array_slice(explode('/', dirname($path)), 0, 3);

        return implode('/', array_filter($segments, static fn (string $s) => $s !== '.' && $s !== ''));
    }

    /** A React msgctxt "plugins/Kanban:SaveBtn" is sent as "SaveBtn" under its folder heading. */
    private function contextHint(string $context, string $folder): string
    {
        $colon = strrpos($context, ':');

        if ($colon !== false && $folder !== '' && str_ends_with($folder, substr($context, 0, $colon))) {
            return substr($context, $colon + 1);
        }

        return $context;
    }

    /**
     * @param PoEntry[] $entries
     * @return PoEntry[]
     */
    private function sortedByFolder(array $entries): array
    {
        $order = [];

        foreach ($entries as $entry) {
            $order[$this->folderOf($entry)] ??= count($order);
        }

        // usort is stable, so entries keep the .po order within a folder.
        usort($entries, fn (PoEntry $a, PoEntry $b) => $order[$this->folderOf($a)] <=> $order[$this->folderOf($b)]);

        return $entries;
    }

    /**
     * @param PoEntry[] $entries
     */
    private function sourceText(array $entries): string
    {
        return implode("\n", array_map(static fn (PoEntry $e) => $e->msgid . "\n" . ($e->msgidPlural ?? ''), $entries));
    }

    /**
     * @param array<string, string[]> $terms
     * @return array<string, string>
     */
    private function preferredForms(array $terms): array
    {
        return array_map(static fn (array $forms) => $forms[0], $terms);
    }

    /**
     * The CLI's final `result` event: the whole stdout for --output-format
     * json, the last such line for stream-json.
     *
     * @return array<string, mixed>|null
     */
    private function resultEvent(string $stdout): ?array
    {
        $whole = json_decode(trim($stdout), true);

        if (is_array($whole) && ($whole['type'] ?? null) === 'result') {
            return $whole;
        }

        $lines = preg_split('/\r?\n/', $stdout) ?: [];

        for ($i = count($lines) - 1; $i >= 0; $i--) {
            if (!str_contains($lines[$i], '"type":"result"')) {
                continue;
            }

            $event = json_decode($lines[$i], true);

            if (is_array($event) && ($event['type'] ?? null) === 'result') {
                return $event;
            }
        }

        return null;
    }

    /**
     * @param array<string, mixed>|null $event
     * @return array{input: int, cached: int, output: int, cost: float}
     */
    private static function usageOf(?array $event): array
    {
        $usage = (array) ($event['usage'] ?? []);
        $cached = (int) ($usage['cache_read_input_tokens'] ?? 0);

        return [
            'input' => (int) ($usage['input_tokens'] ?? 0) + (int) ($usage['cache_creation_input_tokens'] ?? 0) + $cached,
            'cached' => $cached,
            'output' => (int) ($usage['output_tokens'] ?? 0),
            'cost' => (float) ($event['total_cost_usd'] ?? 0),
        ];
    }

    /** @return array{input: int, cached: int, output: int, cost: float} */
    private static function noUsage(): array
    {
        return ['input' => 0, 'cached' => 0, 'output' => 0, 'cost' => 0.0];
    }

    /**
     * @param array{input: int, cached: int, output: int, cost: float} $a
     * @param array{input: int, cached: int, output: int, cost: float} $b
     * @return array{input: int, cached: int, output: int, cost: float}
     */
    private static function addUsage(array $a, array $b): array
    {
        return [
            'input' => $a['input'] + $b['input'],
            'cached' => $a['cached'] + $b['cached'],
            'output' => $a['output'] + $b['output'],
            'cost' => $a['cost'] + $b['cost'],
        ];
    }

    /**
     * Sleeps until a rejected usage limit resets (plus a minute), when
     * `wait_on_rate_limit` is on and the reset is at most 6 hours away.
     * Returns whether the batch should be retried.
     */
    private function waitForRateLimit(?int $resetsAt, ?callable $outputSink): bool
    {
        if ($resetsAt === null || !$this->config->waitOnRateLimit()) {
            return false;
        }

        $wait = $resetsAt - time() + 60;

        if ($wait > 6 * 3600) {
            return false;
        }

        if ($wait > 0) {
            if ($outputSink !== null) {
                $outputSink(sprintf('Usage limit reached; waiting until %s to retry the batch.', date('Y-m-d H:i', time() + $wait)));
            }

            sleep($wait);
        }

        return true;
    }

    /**
     * @param string[] $pendingKeys
     */
    private function isComplete(string $tempPath, array $pendingKeys): bool
    {
        if (!is_file($tempPath)) {
            return false;
        }

        $delta = PoFile::loadFromFile($tempPath);

        foreach ($pendingKeys as $key) {
            $entry = $delta->getEntry($key);

            if ($entry === null || $entry->needsTranslation()) {
                return false;
            }
        }

        return true;
    }

    /**
     * Unix time at which a rejected usage limit resets, from the CLI's
     * stream-json `rate_limit_event` or its plain-text "usage limit reached|{time}" line.
     */
    private function rateLimitResetsAt(string $output): ?int
    {
        if (preg_match_all('/"type":"rate_limit_event","rate_limit_info":\{"status":"rejected","resetsAt":(\d+)/', $output, $m)) {
            return (int) end($m[1]);
        }

        if (preg_match('/usage limit reached\|(\d{9,})/i', $output, $m)) {
            return (int) $m[1];
        }

        return null;
    }

    /** stderr, or the `result` text of a json/stream-json run, shortened for the console. */
    private function failureText(ProcessResult $result): string
    {
        $text = trim($result->stderr);

        if ($text === '') {
            $event = $this->resultEvent($result->stdout);
            $text = is_array($event) ? trim((string) ($event['result'] ?? $event['subtype'] ?? '')) : '';
        }

        $text = $text !== '' ? $text : trim($result->stdout);

        return strlen($text) > 400 ? substr($text, 0, 400) . '…' : $text;
    }

    /**
     * The language's glossary: terms of this .po, then those translated
     * earlier in this run, then, when a reference languages/ directory is
     * configured, those of its .po (earlier sources win).
     *
     * @return array<string, string>
     */
    private function glossaryFor(string $languageCode, TermGlossary $glossary, PoFile $po, ?PoFile $runDelta): array
    {
        $terms = $glossary->forLanguage($languageCode, $po);

        if ($runDelta !== null) {
            $terms += $glossary->extract($runDelta);
        }

        $referencePath = $this->config->referencePoPath($languageCode);

        if ($referencePath === null || !is_file($referencePath)) {
            return $terms;
        }

        $reference = new TermGlossary($this->config->withOverrides(['output_dir' => $this->config->glossaryReferenceDir()]));

        return $terms + $reference->forLanguage($languageCode, PoFile::loadFromFile($referencePath));
    }

    /**
     * @param array{input: int, cached: int, output: int, cost: float}|null $usage
     * @return array{invoked: bool, pendingTotal: int, pendingBefore: int, awaitingReview: int, tempPath: ?string, glossaryTerms: int, warnings: string[], error: ?string, rateLimitResetsAt: ?int, usage: array{input: int, cached: int, output: int, cost: float}}
     */
    private function requestResult(
        bool $invoked = false,
        int $pendingTotal = 0,
        int $pendingBefore = 0,
        int $awaitingReview = 0,
        ?string $tempPath = null,
        int $glossaryTerms = 0,
        array $warnings = [],
        ?string $error = null,
        ?int $rateLimitResetsAt = null,
        ?array $usage = null
    ): array {
        return [
            'invoked' => $invoked,
            'pendingTotal' => $pendingTotal,
            'pendingBefore' => $pendingBefore,
            'awaitingReview' => $awaitingReview,
            'tempPath' => $tempPath,
            'glossaryTerms' => $glossaryTerms,
            'warnings' => $warnings,
            'error' => $error,
            'rateLimitResetsAt' => $rateLimitResetsAt,
            'usage' => $usage ?? self::noUsage(),
        ];
    }

    /**
     * @return array{applied: bool, translated: int, warnings: string[], error: ?string, moPath: ?string}
     */
    private function finalizeResult(
        bool $applied = false,
        int $translated = 0,
        array $warnings = [],
        ?string $error = null,
        ?string $moPath = null
    ): array {
        return [
            'applied' => $applied,
            'translated' => $translated,
            'warnings' => $warnings,
            'error' => $error,
            'moPath' => $moPath,
        ];
    }

    /**
     * @param PoEntry[] $pendingEntries
     */
    private function buildPendingFile(PoFile $po, array $pendingEntries): PoFile
    {
        $delta = PoFile::createEmpty();
        $delta->headers = $po->headers;

        foreach ($pendingEntries as $entry) {
            // One source reference is enough context; a string used in dozens
            // of files would otherwise cost tokens on every read and rewrite.
            $copy = $entry->copy();
            $copy->references = array_slice($entry->references, 0, 1);
            $delta->addEntry($copy);
        }

        return $delta;
    }

    private function buildPrompt(string $languageCode, string $poPath, string $tempPath, int $pendingCount, string $glossaryBlock): string
    {
        $templatePath = $this->config->promptTemplate();
        $template = file_get_contents($templatePath);

        if ($template === false) {
            throw new TranslatorException("Prompt template not found: {$templatePath}");
        }

        $extraPath = $this->config->promptExtraTemplate();
        $extra = $extraPath !== null ? file_get_contents($extraPath) : '';

        if ($extra === false) {
            throw new TranslatorException("Prompt rules not found: {$extraPath}");
        }

        $template = str_replace('{{EXTRA_RULES}}', rtrim($extra), $template);

        $replacements = [
            '{{LANGUAGE_CODE}}' => $languageCode,
            '{{LANGUAGE_NAME}}' => LanguageNames::forCode($languageCode),
            '{{TEXT_DOMAIN}}' => $this->config->textDomain(),
            '{{PROJECT_NAME}}' => $this->config->projectName(),
            '{{PO_FILE_PATH}}' => $poPath,
            '{{TEMP_FILE_PATH}}' => $tempPath,
            '{{PENDING_COUNT}}' => (string) $pendingCount,
            '{{GLOSSARY}}' => $glossaryBlock,
            '{{REFERENCE_PO_FILE_PATH}}' => (string) $this->config->referencePoPath($languageCode),
        ];

        return strtr($template, $replacements);
    }
}
