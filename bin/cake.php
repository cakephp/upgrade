#!/usr/bin/php -q
<?php
// Check platform requirements
require dirname(__DIR__) . '/config/requirements.php';
require dirname(__DIR__) . '/vendor/autoload.php';

use Cake\Console\CommandRunner;
use Cake\Console\ConsoleIo;
use Cake\Upgrade\Application;
use Cake\Upgrade\SelfUpdate\UpdateNotifier;
use Cake\Upgrade\SelfUpdate\Updater;

// Build the runner with an application and root executable name.
$runner = new CommandRunner(new Application(dirname(__DIR__) . '/config'), 'cake');
$exitCode = $runner->run($argv);

// When running from the phar, mention newer releases (at most once a day).
if (defined('CAKE_UPGRADE_PHAR') && UpdateNotifier::isEnabled($argv, getenv())) {
    $notifier = new UpdateNotifier(
        new Updater(CAKE_UPGRADE_VERSION),
        CAKE_UPGRADE_CACHE_DIR . DIRECTORY_SEPARATOR . 'update-check.json',
    );
    $notifier->notify(new ConsoleIo());
}

exit($exitCode);
