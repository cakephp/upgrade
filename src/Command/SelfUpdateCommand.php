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
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */
namespace Cake\Upgrade\Command;

use Cake\Console\Arguments;
use Cake\Console\BaseCommand;
use Cake\Console\CommandFactoryInterface;
use Cake\Console\ConsoleIo;
use Cake\Console\ConsoleOptionParser;
use Cake\Upgrade\SelfUpdate\Updater;
use RuntimeException;

/**
 * Updates cakephp-upgrade.phar to the newest (or a given) release.
 */
class SelfUpdateCommand extends BaseCommand
{
    /**
     * @param \Cake\Console\CommandFactoryInterface|null $factory Command factory instance.
     * @param \Cake\Upgrade\SelfUpdate\Updater|null $updater The updater, built from the running phar by default
     * @param string|null $pharPath The phar to update, the running phar by default
     * @param string|null $cacheDir The directory the phar unpacks into, if known
     */
    public function __construct(
        ?CommandFactoryInterface $factory = null,
        protected ?Updater $updater = null,
        protected ?string $pharPath = null,
        protected ?string $cacheDir = null,
    ) {
        parent::__construct($factory);
        $this->pharPath ??= defined('CAKE_UPGRADE_PHAR') ? (string)constant('CAKE_UPGRADE_PHAR') : null;
        $this->cacheDir ??= defined('CAKE_UPGRADE_CACHE_DIR') ? (string)constant('CAKE_UPGRADE_CACHE_DIR') : null;
        $version = defined('CAKE_UPGRADE_VERSION') ? (string)constant('CAKE_UPGRADE_VERSION') : 'dev';
        $this->updater ??= new Updater($version);
    }

    /**
     * @inheritDoc
     */
    public static function defaultName(): string
    {
        return 'self-update';
    }

    /**
     * @inheritDoc
     */
    public static function getDescription(): string
    {
        return 'Update cakephp-upgrade.phar to the latest release.';
    }

    /**
     * Execute.
     *
     * @param \Cake\Console\Arguments $args The command arguments.
     * @param \Cake\Console\ConsoleIo $io The console io
     * @return int|null
     */
    public function execute(Arguments $args, ConsoleIo $io): ?int
    {
        if ($this->pharPath === null) {
            $io->error('self-update only works for cakephp-upgrade.phar.');
            $io->out('This copy runs from a git checkout. Update it with `git pull && composer install --no-dev`.');

            return static::CODE_ERROR;
        }

        /** @var \Cake\Upgrade\SelfUpdate\Updater $updater */
        $updater = $this->updater;

        try {
            if ($args->getOption('rollback')) {
                $updater->rollback($this->pharPath);
                $io->success('Restored the previous version of ' . $this->pharPath . '.');

                return static::CODE_SUCCESS;
            }

            return $this->update($args, $io, $updater);
        } catch (RuntimeException $e) {
            $io->error($e->getMessage());

            return static::CODE_ERROR;
        }
    }

    /**
     * @param \Cake\Console\Arguments $args The command arguments.
     * @param \Cake\Console\ConsoleIo $io The console io
     * @param \Cake\Upgrade\SelfUpdate\Updater $updater The updater
     * @return int
     */
    protected function update(Arguments $args, ConsoleIo $io, Updater $updater): int
    {
        /** @var string $pharPath */
        $pharPath = $this->pharPath;
        $requested = $args->getArgument('version');
        $current = $updater->getCurrentVersion();

        if ($requested !== null && Updater::normalizeVersion($requested) === null) {
            $io->error("`{$requested}` is not a valid version.");

            return static::CODE_ERROR;
        }

        $release = $updater->findRelease($requested);
        if ($release === null) {
            $io->error($requested === null
                ? 'No release with a phar was found.'
                : "No release {$requested} with a phar was found.");

            return static::CODE_ERROR;
        }

        $io->out("Current version: <info>{$current}</info>");
        $io->out(($requested === null ? 'Latest' : 'Requested') . " version: <info>{$release->version}</info>");

        $isNewer = $updater->isNewer($release->version);
        if ($args->getOption('check')) {
            if ($isNewer) {
                $io->out('An update is available. Run `self-update` to install it.');
            } else {
                $io->out('You are using the latest version.');
            }

            return static::CODE_SUCCESS;
        }

        // An explicit version is installed as asked, which allows downgrades.
        if ($requested === null && !$isNewer && !$args->getOption('force')) {
            $io->success('You are already using the latest version.');

            return static::CODE_SUCCESS;
        }

        $io->out("Downloading {$release->tag}...");
        $downloaded = $updater->download($release, $pharPath);
        $updater->install($downloaded, $pharPath);

        if ($this->cacheDir !== null && defined('ROOT')) {
            // Leaves only the copy this process runs from, which the next
            // self-update cleans up.
            Updater::pruneCache($this->cacheDir, basename(ROOT));
        }

        $io->success("Updated {$pharPath} to {$release->version}.");
        $io->out('Use `self-update --rollback` to go back to ' . $current . '.');

        return static::CODE_SUCCESS;
    }

    /**
     * @param \Cake\Console\ConsoleOptionParser $parser The parser to build
     * @return \Cake\Console\ConsoleOptionParser
     */
    protected function buildOptionParser(ConsoleOptionParser $parser): ConsoleOptionParser
    {
        $parser
            ->setDescription([
                static::getDescription(),
                '',
                'Downloads the newest release from GitHub, verifies its SHA-256 checksum and ' .
                'phar signature, and replaces the running phar. The previous phar is kept ' .
                'next to it with an `.old` suffix.',
                '',
                'Set GITHUB_TOKEN if you run into GitHub API rate limits.',
            ])
            ->addArgument('version', [
                'help' => 'Install this release instead of the newest one, e.g. to downgrade.',
                'required' => false,
            ])
            ->addOption('check', [
                'help' => 'Only check whether an update is available.',
                'boolean' => true,
            ])
            ->addOption('force', [
                'help' => 'Reinstall the newest release even if it is not newer.',
                'boolean' => true,
            ])
            ->addOption('rollback', [
                'help' => 'Restore the phar that the last update replaced.',
                'boolean' => true,
            ]);

        return $parser;
    }
}
