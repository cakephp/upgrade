<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         4.0.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */
namespace Cake\Upgrade\Command;

use Cake\Console\Arguments;
use Cake\Console\BaseCommand;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\Upgrade\Rector\RectorRunner;
use Cake\Upgrade\Rector\RulesetRegistry;

/**
 * Runs rector rulesets against the provided path.
 */
class RectorCommand extends BaseCommand
{
    /** Matches Rector’s CHANGED_CODE status for a dry run with changes. */
    public const CODE_CHANGES = RectorRunner::CHANGES;

    /**
     * Execute.
     *
     * @param \Cake\Console\Arguments $args The command arguments.
     * @param \Cake\Console\ConsoleIo $io The console io
     * @return int|null
     */
    public function execute(Arguments $args, ConsoleIo $io): ?int
    {
        $sets = (new RulesetRegistry())->all();
        if ($args->getOption('list')) {
            $io->out(implode(PHP_EOL, array_keys($sets)));

            return static::CODE_SUCCESS;
        }

        $name = (string)$args->getOption('rules');
        if (!isset($sets[$name])) {
            $io->error("Unknown ruleset `{$name}`. Use --list to see available rulesets.");

            return static::CODE_ERROR;
        }

        $path = (string)$args->getArgument('path');
        if ($path === '') {
            $io->error('Provide an application path or use --list.');

            return static::CODE_ERROR;
        }

        if (!file_exists($path)) {
            $io->error("The provided path `{$path}` does not exist.");

            return static::CODE_ERROR;
        }

        $autoload = $args->getOption('autoload');
        if (empty($autoload)) {
            $autoload = $this->detectAutoload($io, $path);
        }
        if ($autoload === null) {
            $io->error('No autoload file could be found. Use the `--autoload` flag to provide a path.');

            return static::CODE_ERROR;
        }
        if (!file_exists($autoload)) {
            $io->error("The autoload file `{$autoload}` does not exist. Use the `--autoload` flag to provide a path.");

            return static::CODE_ERROR;
        }

        $exitCode = $this->runRector($io, $args, $autoload, $sets[$name]);
        $dryRun = $args->getOption('dry-run');
        if ($dryRun && $exitCode === static::CODE_CHANGES) {
            $io->out('Rector found changes');

            return static::CODE_CHANGES;
        }
        if ($exitCode !== static::CODE_SUCCESS) {
            $io->error('Rector failed');

            return static::CODE_ERROR;
        }
        $io->success($dryRun ? 'No changes required' : 'Rector applied successfully');

        return static::CODE_SUCCESS;
    }

    /**
     * Run rector as a sub-process.
     *
     * @param \Cake\Console\ConsoleIo $io The io object to output with
     * @param \Cake\Console\Arguments $args The Arguments object
     * @param string $autoload The autoload file path.
     * @param string $config The selected ruleset path.
     * @return int
     */
    protected function runRector(ConsoleIo $io, Arguments $args, string $autoload, string $config): int
    {
        $io->info('Starting rector at ' . date('Y-m-d H:i:s'));

        return (new RectorRunner())->run(
            $io,
            (string)realpath((string)$args->getArgument('path')),
            $config,
            $autoload,
            dryRun: (bool)$args->getOption('dry-run'),
            perFile: (bool)$args->getOption('per-file'),
            debug: (bool)$args->getOption('verbose'),
            noDiffs: (bool)$args->getOption('no-diffs'),
        );
    }

    /**
     * Find the application autoload file by traversing up the file system
     * looking for a `vendor/autoload.php` file.
     *
     * @param \Cake\Console\ConsoleIo $io The io object
     * @param string $path The path to start scanning from
     * @return string|null The path to a vendor/autoload.php or null
     */
    protected function detectAutoload(ConsoleIo $io, string $path): ?string
    {
        $path = realpath($path);
        $io->verbose("Detecting autoload file for {$path}");
        $segments = explode(DIRECTORY_SEPARATOR, $path);
        while (true) {
            if (count($segments) === 0) {
                break;
            }
            $check = implode(DIRECTORY_SEPARATOR, $segments) . '/vendor/autoload.php';
            $io->verbose("-> Checking {$check}");

            if (file_exists($check)) {
                $io->verbose("-> Found {$check}");

                return $check;
            }
            array_pop($segments);
        }

        return null;
    }

    /**
     * Gets the option parser instance and configures it.
     *
     * @param \Cake\Console\ConsoleOptionParser $parser The parser to build
     * @return \Cake\Console\ConsoleOptionParser
     */
    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser
            ->setDescription([
                'Apply rector refactoring rules',
                '',
                'Run rector rules against `path`. By default the <info>cakephp50</info> ' .
                'rules are run.',
                '',
                'You will want to run the <info>cakephp50</info> rules multiple times on ' .
                'subdirectories of your application:',
                '',
                '<info>bin/cake upgrade rector ~/app/src</info>',
                '<info>bin/cake upgrade rector ~/app/config</info>',
                '<info>bin/cake upgrade rector ~/app/templates</info>',
                '<info>bin/cake upgrade rector ~/app/tests</info>',
            ])
            ->addArgument('path', [
                'help' => 'The path to the application or plugin.',
            ])
            ->addOption('list', [
                'help' => 'List available Rector rulesets.',
                'boolean' => true,
            ])
            ->addOption('rules', [
                'help' => 'The rector ruleset to run',
                'default' => 'cakephp50',
            ])
            ->addOption('autoload', [
                'help' => 'The path to the application/plugin autoload if one cannot be auto-detected, ' .
                    'or is detected incorrectly.',
            ])
            ->addOption('per-file', [
                'help' => 'Run rector on a per-file basis instead of the whole directory.',
                'boolean' => true,
            ])
            ->addOption('dry-run', [
                'help' => 'Enable to get a preview of what modifications will be applied.',
                'boolean' => true,
                'short' => 'd',
            ])
            ->addOption('no-diffs', [
                'help' => 'Hide Rector diffs for large changes.',
                'boolean' => true,
            ]);

        return $parser;
    }
}
