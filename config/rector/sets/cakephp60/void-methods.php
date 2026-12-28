<?php
declare(strict_types=1);

use Cake\Upgrade\Rector\Cake6\RemoveAssignmentFromVoidMethodRector;
use Cake\Upgrade\Rector\Cake6\VoidMethod;
use Rector\Config\RectorConfig;

return static function (RectorConfig $rectorConfig): void {
    // Remove assignments from methods that now return void instead of bool
    // @see https://github.com/cakephp/cakephp/pull/19220
    // @see https://github.com/cakephp/cakephp/pull/19243
    $rectorConfig->ruleWithConfiguration(RemoveAssignmentFromVoidMethodRector::class, [
        // ServerRequest::allowMethod() - returns void or throws MethodNotAllowedException
        new VoidMethod('Cake\Http\ServerRequest', 'allowMethod'),
        // Configure::load() - returns void or throws CakeException
        new VoidMethod('Cake\Core\Configure', 'load'),
        // ResponseEmitter::emit() - returns void
        new VoidMethod('Cake\Http\ResponseEmitter', 'emit'),
        // Session::close() - returns void or throws RuntimeException
        new VoidMethod('Cake\Http\Session', 'close'),
        // Table::deleteOrFail() - returns void or throws PersistenceFailedException
        new VoidMethod('Cake\ORM\Table', 'deleteOrFail'),
        // Table::deleteManyOrFail() - returns void or throws PersistenceFailedException
        new VoidMethod('Cake\ORM\Table', 'deleteManyOrFail'),
        // FixtureInterface::insert() - returns void
        new VoidMethod('Cake\Datasource\FixtureInterface', 'insert'),
        new VoidMethod('Cake\TestSuite\Fixture\TestFixture', 'insert'),
        // FixtureInterface::truncate() - returns void
        new VoidMethod('Cake\Datasource\FixtureInterface', 'truncate'),
        new VoidMethod('Cake\TestSuite\Fixture\TestFixture', 'truncate'),
        // ConsoleInputArgument::validateChoice() - returns void or throws ConsoleException
        new VoidMethod('Cake\Console\ConsoleInputArgument', 'validateChoice'),
        // ConsoleInputOption::validateChoice() - returns void or throws ConsoleException
        new VoidMethod('Cake\Console\ConsoleInputOption', 'validateChoice'),
    ]);
};
