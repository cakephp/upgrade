<?php
declare(strict_types=1);

namespace Cake\Upgrade\Rector;

use Cake\Console\ConsoleIo;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Symfony\Component\Process\Process;

final class RectorRunner
{
    public const CHANGES = 2;

    public function run(
        ConsoleIo $io,
        string $path,
        string $config,
        string $autoload,
        bool $dryRun = false,
        bool $perFile = false,
        bool $debug = false,
        bool $noDiffs = false,
    ): int {
        $command = [
            PHP_BINARY,
            ROOT . '/vendor/rector/rector/bin/rector',
            'process',
            '--autoload-file=' . $autoload,
            '--config=' . $config,
            '--clear-cache',
        ];
        foreach (['--dry-run' => $dryRun, '--debug' => $debug, '--no-diffs' => $noDiffs] as $flag => $enabled) {
            if ($enabled) {
                $command[] = $flag;
            }
        }

        $total = $changed = 0;
        $failed = false;
        foreach ($this->targets($path, $perFile) as $target) {
            if ($perFile) {
                $io->out('Processing ' . $target);
            }
            $process = new Process([...$command, $target], timeout: null);
            $io->verbose('Running <info>' . $process->getCommandLine() . '</info>');
            $process->start();
            foreach ($process as $type => $data) {
                if ($type === Process::OUT) {
                    $io->out($data);
                } else {
                    $io->err($data);
                }
            }

            $total++;
            $status = $process->getExitCode();
            if ($dryRun && $status === self::CHANGES) {
                $changed++;
            } elseif ($status !== 0) {
                $failed = true;
            }
        }

        if ($perFile) {
            $io->out("{$changed}/{$total} files changed.");
        }
        if ($failed) {
            return 1;
        }

        return $changed ? self::CHANGES : 0;
    }

    /**
     * @return iterable<string>
     */
    private function targets(string $path, bool $perFile): iterable
    {
        if (!$perFile || is_file($path)) {
            yield $path;

            return;
        }

        $files = new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS);
        foreach (new RecursiveIteratorIterator($files) as $file) {
            if ($file->isFile() && in_array($file->getExtension(), ['php', 'ctp'], true)) {
                yield $file->getPathname();
            }
        }
    }
}
