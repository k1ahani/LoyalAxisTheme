<?php

declare(strict_types=1);

namespace LoyalAxis\I18nTranslator;

use LoyalAxis\I18nTranslator\Exceptions\TranslatorException;

/**
 * Minimal, dependency-free process runner (no symfony/process) built on
 * proc_open. Accepts an argv array directly — PHP passes it to the OS
 * without a shell in between, so no manual escaping is needed and the
 * behaviour is identical on Windows and Linux.
 *
 * Any input is written to the child's STDIN rather than passed as a
 * command-line argument. This matters in practice: a multi-line prompt
 * passed as an argv element can be silently mangled when the target is a
 * .bat/.cmd shim (as `claude` commonly is when installed via npm on
 * Windows) — PHP wraps those with cmd.exe, and cmd.exe's line-oriented
 * parser does not handle embedded newlines inside a single argument.
 * A byte stream over a pipe has no such limitation.
 */
final class ProcessRunner
{
    /**
     * @param string[] $command argv, first element is the executable
     * @param null|callable(string, bool): void $onOutput Called with each
     *        chunk of child output as it arrives — ($chunk, $isStderr) —
     *        so callers can stream it to the console live instead of
     *        waiting for the process to finish. The full output is still
     *        accumulated and returned in the ProcessResult regardless.
     *        When given, the child's stdout/stderr are captured via temp
     *        files rather than pipes — see {@see runStreaming()}.
     */
    public function run(array $command, ?string $cwd, int $timeoutSeconds, string $stdin = '', ?callable $onOutput = null): ProcessResult
    {
        if ($onOutput !== null) {
            return $this->runStreaming($command, $cwd, $timeoutSeconds, $stdin, $onOutput);
        }

        return $this->runBuffered($command, $cwd, $timeoutSeconds, $stdin);
    }

    /**
     * Buffered path: capture stdout/stderr over pipes and return them once
     * the process finishes. Used when the caller does not need live output.
     *
     * @param string[] $command
     */
    private function runBuffered(array $command, ?string $cwd, int $timeoutSeconds, string $stdin): ProcessResult
    {
        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        // Deliberately no 'bypass_shell' option: on Windows, leaving it at
        // its default (false) lets PHP transparently wrap .bat/.cmd
        // executables (e.g. an npm-installed `claude.cmd` shim) with
        // cmd.exe as needed. Setting it true would break that resolution.
        $process = proc_open($command, $descriptors, $pipes, $cwd ?: null);

        if (!is_resource($process)) {
            throw new TranslatorException('Unable to start process: ' . implode(' ', $command));
        }

        stream_set_blocking($pipes[0], false);
        stream_set_blocking($pipes[1], false);
        stream_set_blocking($pipes[2], false);

        $stdinLength = strlen($stdin);
        $stdinWritten = 0;

        if ($stdinLength === 0) {
            fclose($pipes[0]);
            $pipes[0] = null;
        }

        $stdout = '';
        $stderr = '';
        $timedOut = false;
        $start = microtime(true);

        do {
            if ($pipes[0] !== null) {
                $chunk = substr($stdin, $stdinWritten, 8192);
                $written = @fwrite($pipes[0], $chunk);

                if ($written === false || ($written === 0 && $chunk !== '')) {
                    fclose($pipes[0]);
                    $pipes[0] = null;
                } else {
                    $stdinWritten += $written;

                    if ($stdinWritten >= $stdinLength) {
                        fclose($pipes[0]);
                        $pipes[0] = null;
                    }
                }
            }

            $status = proc_get_status($process);
            $stdout .= (string) stream_get_contents($pipes[1]);
            $stderr .= (string) stream_get_contents($pipes[2]);

            if (!$status['running']) {
                break;
            }

            if ((microtime(true) - $start) > $timeoutSeconds) {
                $timedOut = true;
                proc_terminate($process);
                break;
            }

            usleep(50_000);
        } while (true);

        if ($pipes[0] !== null) {
            fclose($pipes[0]);
        }

        $stdout .= (string) stream_get_contents($pipes[1]);
        $stderr .= (string) stream_get_contents($pipes[2]);

        fclose($pipes[1]);
        fclose($pipes[2]);

        $exitCode = $timedOut ? -1 : (int) proc_close($process);

        return new ProcessResult($exitCode, $stdout, $stderr, $timedOut);
    }

    /**
     * Streaming path: redirect the child's stdout/stderr to temp files and
     * "tail" them so new output can be forwarded to $onOutput as it is
     * written, giving a live view of a long-running child.
     *
     * Why files and not pipes: on Windows, the anonymous pipes proc_open
     * creates are effectively blocking and OS-buffered — stream_set_blocking
     * has no real effect on them — so the parent cannot read a child's
     * output incrementally; it only arrives once the child exits. Redirecting
     * to a regular file sidesteps that entirely: the child writes and flushes
     * to disk as it goes (the Claude CLI's stream-json emits one line per
     * event), and the parent re-reads the growing file each poll. stdin
     * stays a pipe so the prompt can still be delivered over STDIN.
     *
     * @param string[] $command
     */
    private function runStreaming(array $command, ?string $cwd, int $timeoutSeconds, string $stdin, callable $onOutput): ProcessResult
    {
        $outFile = self::tempFile();
        $errFile = self::tempFile();

        $descriptors = [
            0 => ['pipe', 'r'],
            1 => ['file', $outFile, 'w'],
            2 => ['file', $errFile, 'w'],
        ];

        $process = proc_open($command, $descriptors, $pipes, $cwd ?: null);

        if (!is_resource($process)) {
            @unlink($outFile);
            @unlink($errFile);
            throw new TranslatorException('Unable to start process: ' . implode(' ', $command));
        }

        // The prompt is small (a few KB, well under the OS pipe buffer), so
        // a single blocking write followed by closing STDIN is sufficient and
        // avoids interleaving stdin writes with the read loop below.
        if ($stdin !== '') {
            fwrite($pipes[0], $stdin);
        }

        fclose($pipes[0]);

        $outFh = fopen($outFile, 'rb');
        $errFh = fopen($errFile, 'rb');

        if ($outFh === false || $errFh === false) {
            throw new TranslatorException("Unable to open capture file for reading: {$outFile}");
        }

        $stdout = '';
        $stderr = '';
        $outOffset = 0;
        $errOffset = 0;
        $timedOut = false;
        $start = microtime(true);

        do {
            $status = proc_get_status($process);
            $this->tail($outFh, $outOffset, $stdout, false, $onOutput);
            $this->tail($errFh, $errOffset, $stderr, true, $onOutput);

            if (!$status['running']) {
                break;
            }

            if ((microtime(true) - $start) > $timeoutSeconds) {
                $timedOut = true;
                proc_terminate($process);
                break;
            }

            usleep(100_000);
        } while (true);

        // Final pass: the child may have written its last bytes between our
        // previous read and its exit.
        $this->tail($outFh, $outOffset, $stdout, false, $onOutput);
        $this->tail($errFh, $errOffset, $stderr, true, $onOutput);

        fclose($outFh);
        fclose($errFh);

        $exitCode = $timedOut ? -1 : (int) proc_close($process);

        @unlink($outFile);
        @unlink($errFile);

        return new ProcessResult($exitCode, $stdout, $stderr, $timedOut);
    }

    /**
     * Reads whatever has been appended to a capture file since the last
     * read, appends it to the running buffer, and forwards the new bytes to
     * $onOutput. The explicit fseek() clears any end-of-file state so the
     * next read picks up bytes the child has written in the meantime.
     *
     * @param resource $fh
     */
    private function tail($fh, int &$offset, string &$buffer, bool $isStderr, callable $onOutput): void
    {
        fseek($fh, $offset);
        $chunk = (string) stream_get_contents($fh);

        if ($chunk === '') {
            return;
        }

        $offset += strlen($chunk);
        $buffer .= $chunk;
        $onOutput($chunk, $isStderr);
    }

    private static function tempFile(): string
    {
        $path = tempnam(sys_get_temp_dir(), 'i18n_proc_');

        if ($path === false) {
            throw new TranslatorException('Unable to create a temporary capture file.');
        }

        return $path;
    }
}
