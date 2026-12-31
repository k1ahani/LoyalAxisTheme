<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

/**
 * Turns the Claude Code CLI's `--output-format stream-json` byte stream
 * (newline-delimited JSON, one event per line) into short, human-readable
 * lines that can be printed to the console live while Claude is working.
 *
 * The CLI, run with plain `-p`, buffers and only prints its final answer
 * once it finishes — so nothing is visible during the (often minute-plus)
 * translation run. Streaming JSON instead emits an event for every step:
 * the assistant's narration, each tool call (Read/Grep/Edit), and a final
 * result event. This renderer decodes those and hands the interesting bits
 * to an emit callback, giving the operator a live view of what Claude is
 * doing without having to parse raw JSON.
 *
 * Chunks arrive from the pipe on arbitrary byte boundaries, so complete
 * lines are reassembled in an internal buffer; call {@see flush()} once the
 * process has exited to render any trailing, newline-less remainder.
 */
final class ClaudeStreamRenderer
{
    private string $buffer = '';

    /** @var \Closure(string): void */
    private \Closure $emit;

    /**
     * @param callable(string): void $emit receives one ready-to-print line
     * @param bool $showText false hides the assistant's text (an inline
     *        run's answer is the JSON of translations, not narration)
     */
    public function __construct(callable $emit, private readonly bool $showText = true)
    {
        $this->emit = \Closure::fromCallable($emit);
    }

    public function feed(string $chunk): void
    {
        $this->buffer .= $chunk;

        while (($newline = strpos($this->buffer, "\n")) !== false) {
            $line = rtrim(substr($this->buffer, 0, $newline), "\r");
            $this->buffer = substr($this->buffer, $newline + 1);

            if ($line !== '') {
                $this->renderLine($line);
            }
        }
    }

    public function flush(): void
    {
        $remainder = trim($this->buffer);
        $this->buffer = '';

        if ($remainder !== '') {
            $this->renderLine($remainder);
        }
    }

    private function renderLine(string $line): void
    {
        $event = json_decode($line, true);

        if (!is_array($event)) {
            // Not a JSON event (e.g. the CLI fell back to plain text or
            // printed a diagnostic) — surface it verbatim.
            $this->line($line);

            return;
        }

        switch ($event['type'] ?? '') {
            case 'system':
                if (($event['subtype'] ?? '') === 'init') {
                    $model = isset($event['model']) ? " (model: {$event['model']})" : '';
                    $this->line("claude: session started{$model}");
                }
                break;

            case 'assistant':
                $this->renderAssistant((array) ($event['message'] ?? []));
                break;

            case 'result':
                $this->renderResult($event);
                break;

            // 'user' events carry tool results, which are large and already
            // implied by the preceding tool call — intentionally not shown.
        }
    }

    /**
     * @param array<string, mixed> $message
     */
    private function renderAssistant(array $message): void
    {
        foreach ((array) ($message['content'] ?? []) as $block) {
            $block = (array) $block;

            switch ($block['type'] ?? '') {
                case 'text':
                    $text = trim((string) ($block['text'] ?? ''));

                    if ($text === '' || !$this->showText) {
                        break;
                    }

                    foreach (preg_split('/\r?\n/', $text) ?: [] as $textLine) {
                        if (trim($textLine) !== '') {
                            $this->line('claude> ' . $textLine);
                        }
                    }
                    break;

                case 'tool_use':
                    $this->line('  + ' . $this->describeTool(
                        (string) ($block['name'] ?? '?'),
                        (array) ($block['input'] ?? [])
                    ));
                    break;
            }
        }
    }

    /**
     * @param array<string, mixed> $input
     */
    private function describeTool(string $name, array $input): string
    {
        return match ($name) {
            'Read' => 'Read ' . $this->basename((string) ($input['file_path'] ?? '')),
            'Edit' => 'Edit ' . $this->basename((string) ($input['file_path'] ?? '')),
            'Write' => 'Write ' . $this->basename((string) ($input['file_path'] ?? '')),
            'Grep' => 'Grep "' . (string) ($input['pattern'] ?? '') . '"',
            'Glob' => 'Glob "' . (string) ($input['pattern'] ?? '') . '"',
            default => trim($name . ' ' . $this->compact($input)),
        };
    }

    /**
     * @param array<string, mixed> $event
     */
    private function renderResult(array $event): void
    {
        $isError = !empty($event['is_error']) || (($event['subtype'] ?? 'success') !== 'success');

        $parts = [];

        if (isset($event['duration_ms'])) {
            $parts[] = round(((float) $event['duration_ms']) / 1000, 1) . 's';
        }

        if (isset($event['usage']) && is_array($event['usage'])) {
            $usage = $event['usage'];
            $cached = (int) ($usage['cache_read_input_tokens'] ?? 0);
            $input = (int) ($usage['input_tokens'] ?? 0) + (int) ($usage['cache_creation_input_tokens'] ?? 0) + $cached;
            $parts[] = sprintf('%d in (%d cached), %d out tokens', $input, $cached, (int) ($usage['output_tokens'] ?? 0));
        }

        if (isset($event['total_cost_usd'])) {
            $parts[] = '$' . number_format((float) $event['total_cost_usd'], 4);
        }

        $suffix = $parts === [] ? '' : ' (' . implode(', ', $parts) . ')';
        $this->line('claude: ' . ($isError ? 'finished with errors' : 'done') . $suffix);
    }

    private function basename(string $path): string
    {
        $path = str_replace('\\', '/', $path);

        return $path === '' ? '' : basename($path);
    }

    /**
     * @param array<string, mixed> $data
     */
    private function compact(array $data): string
    {
        $json = json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        if ($json === false) {
            return '';
        }

        return strlen($json) > 120 ? substr($json, 0, 117) . '...' : $json;
    }

    private function line(string $text): void
    {
        ($this->emit)('    ' . $text);
    }
}
