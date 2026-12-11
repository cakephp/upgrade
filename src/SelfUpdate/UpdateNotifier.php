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
namespace Cake\Upgrade\SelfUpdate;

use Cake\Console\ConsoleIo;
use Closure;
use Throwable;

/**
 * Tells phar users when a newer release is available.
 *
 * Looks up the newest release at most once per interval, with a short
 * timeout, and remembers the result in a state file. It never installs
 * anything and never fails the command it runs after.
 */
class UpdateNotifier
{
    public const DISABLE_ENV = 'CAKE_UPGRADE_NO_UPDATE_CHECK';

    /**
     * @var \Closure(): int
     */
    protected Closure $clock;

    /**
     * @param \Cake\Upgrade\SelfUpdate\Updater $updater The updater
     * @param string $stateFile File that remembers the last check
     * @param int $interval Seconds between checks
     * @param float $timeout Timeout of the release lookup in seconds
     * @param \Closure(): int|null $clock Returns the current timestamp
     */
    public function __construct(
        protected Updater $updater,
        protected string $stateFile,
        protected int $interval = 86400,
        protected float $timeout = 2.0,
        ?Closure $clock = null,
    ) {
        $this->clock = $clock ?? time(...);
    }

    /**
     * Whether the update check should run for this invocation.
     *
     * @param list<string> $argv The command line arguments
     * @param array<string, mixed> $env Environment variables
     * @return bool
     */
    public static function isEnabled(array $argv, array $env): bool
    {
        if (!empty($env[static::DISABLE_ENV]) || !empty($env['CI'])) {
            return false;
        }
        $command = $argv[1] ?? '';

        return $command !== '' && $command !== 'self-update' && !str_starts_with($command, '-');
    }

    /**
     * The newest released version if it is newer than the running phar.
     *
     * @return string|null
     */
    public function newerVersion(): ?string
    {
        $now = ($this->clock)();
        $state = $this->readState();

        if ($state !== null && $now - $state['checked'] < $this->interval) {
            $latest = $state['latest'];
        } else {
            try {
                $latest = $this->updater->findRelease(null, $this->timeout)?->version;
            } catch (Throwable) {
                $latest = null;
            }
            // Also remember failed lookups, so being offline doesn't slow
            // down every run.
            $this->writeState(['checked' => $now, 'latest' => $latest]);
        }

        return $latest !== null && $this->updater->isNewer($latest) ? $latest : null;
    }

    /**
     * Print a notice when a newer release is available.
     *
     * @param \Cake\Console\ConsoleIo $io The console io
     * @return void
     */
    public function notify(ConsoleIo $io): void
    {
        $latest = $this->newerVersion();
        if ($latest === null) {
            return;
        }

        $io->err('');
        $io->err(sprintf(
            '<warning>cakephp-upgrade %s is available (you have %s). Run `self-update` to update.</warning>',
            $latest,
            $this->updater->getCurrentVersion(),
        ));
    }

    /**
     * @return array{checked: int, latest: string|null}|null
     */
    protected function readState(): ?array
    {
        if (!is_file($this->stateFile)) {
            return null;
        }
        $state = json_decode((string)file_get_contents($this->stateFile), true);
        if (!is_array($state) || !is_int($state['checked'] ?? null)) {
            return null;
        }
        $latest = $state['latest'] ?? null;

        return ['checked' => $state['checked'], 'latest' => is_string($latest) ? $latest : null];
    }

    /**
     * @param array{checked: int, latest: string|null} $state The state
     * @return void
     */
    protected function writeState(array $state): void
    {
        $dir = dirname($this->stateFile);
        if (!is_dir($dir)) {
            @mkdir($dir, 0777, true);
        }
        @file_put_contents($this->stateFile, (string)json_encode($state));
    }
}
