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
use Cake\Upgrade\UpgradePlan;
use InvalidArgumentException;

/**
 * Entry point into the upgrade process
 */
class UpgradeCommand extends BaseCommand
{
    /**
     * Execute.
     *
     * @param \Cake\Console\Arguments $args The command arguments.
     * @param \Cake\Console\ConsoleIo $io The console io
     * @return int|null
     */
    public function execute(Arguments $args, ConsoleIo $io): ?int
    {
        $path = (string)$args->getArgument('path');
        $root = realpath($path);
        if ($path === '' || $root === false || !is_dir($root)) {
            $io->error("Invalid application directory: {$path}");

            return static::CODE_ERROR;
        }

        try {
            $plan = UpgradePlan::between($args->getOption('from'), $args->getOption('to'));
        } catch (InvalidArgumentException $exception) {
            $io->error($exception->getMessage());

            return static::CODE_ERROR;
        }

        $directories = [];
        foreach (['src', 'tests', 'config', 'templates'] as $name) {
            $directory = $root . DIRECTORY_SEPARATOR . $name;
            if (is_dir($directory)) {
                $directories[] = $directory;
            }
        }
        if (!$directories) {
            $io->error('No src, tests, config or templates directory found.');

            return static::CODE_ERROR;
        }

        $dryRun = $args->getOption('dry-run');
        $result = static::CODE_SUCCESS;
        foreach ($plan->rulesets as $rules) {
            $io->out("<info>Applying {$rules} Rector rules</info>");
            $options = ['--rules', $rules];
            if ($dryRun) {
                $options[] = '--dry-run';
            }
            foreach ($directories as $directory) {
                $status = $this->executeCommand(RectorCommand::class, [...$options, $directory], $io);
                if ($dryRun && $status === RectorCommand::CODE_CHANGES) {
                    $result = RectorCommand::CODE_CHANGES;
                } elseif ($status !== static::CODE_SUCCESS) {
                    return static::CODE_ERROR;
                }
            }
        }

        if (!$dryRun) {
            $io->out('Next upgrade your <info>composer.json</info>.');
            $io->out("Run <info>composer require -W 'cakephp/cakephp:^{$plan->target}'</info>.");
        }

        return $result;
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
                'Apply CakePHP rules to src, tests, config and templates. Defaults to 5.0 and 5.1.',
                'Use upgrade rector --rules to run a specific ruleset on an individual directory.',
            ])
            ->addArgument('path', [
                'help' => 'The path to the application or plugin.',
                'required' => true,
            ])
            ->addOption('from', [
                'help' => 'Current CakePHP version, e.g. 5.2. Requires --to.',
            ])
            ->addOption('to', [
                'help' => 'Target CakePHP version, e.g. 6.0. Requires --from.',
            ])
            ->addOption('dry-run', [
                'help' => 'Dry run.',
                'boolean' => true,
            ]);

        return $parser;
    }
}
