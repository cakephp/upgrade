<?php
declare(strict_types=1);

use Cake\Upgrade\Rector\Cake6\ConsoleArgumentRector;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\MethodCall\RenameMethodRector;
use Rector\Renaming\ValueObject\MethodCallRename;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rule(ConsoleArgumentRector::class);

    // Rename validChoice() to validateChoice() for console input classes
    // @see https://github.com/cakephp/cakephp/pull/19220
    $rectorConfig->ruleWithConfiguration(RenameMethodRector::class, [
        new MethodCallRename('Cake\Console\ConsoleInputArgument', 'validChoice', 'validateChoice'),
        new MethodCallRename('Cake\Console\ConsoleInputOption', 'validChoice', 'validateChoice'),
    ]);
};
