<?php
declare(strict_types=1);

use Cake\Upgrade\Rector\Cake4\RemoveIntermediaryMethod\RemoveIntermediaryMethod;
use Cake\Upgrade\Rector\Cake4\RemoveIntermediaryMethod\RemoveIntermediaryMethodRector;
use Cake\Upgrade\Rector\PropertyFetchToMethodCall\PropertyFetchToMethodCall;
use Cake\Upgrade\Rector\PropertyFetchToMethodCall\PropertyFetchToMethodCallRector;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\MethodCall\RenameMethodRector;
use Rector\Renaming\ValueObject\MethodCallRename;

# source: https://book.cakephp.org/4.next/en/appendices/4-3-migration-guide.html
return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->ruleWithConfiguration(
        RenameMethodRector::class,
        [new MethodCallRename('Cake\Controller\Component', 'shutdown', 'afterFilter')],
    );

    $rectorConfig->ruleWithConfiguration(PropertyFetchToMethodCallRector::class, [
        new PropertyFetchToMethodCall('Cake\Network\Socket', 'connected', 'isConnected'),
        new PropertyFetchToMethodCall('Cake\Network\Socket', 'encrypted', 'isEncrypted'),
        new PropertyFetchToMethodCall('Cake\Network\Socket', 'lastError', 'lastError'),
    ]);

    $rectorConfig->ruleWithConfiguration(
        RemoveIntermediaryMethodRector::class,
        [new RemoveIntermediaryMethod('getTableLocator', 'get', 'fetchTable')],
    );

    // These rector rules were removed in rector 0.17 - see https://github.com/rectorphp/rector-src/pull/3777
    //$rectorConfig->ruleWithConfiguration(MethodCallToAnotherMethodCallWithArgumentsRector::class, [
    //    new MethodCallToAnotherMethodCallWithArguments(
    //        'Cake\Database\DriverInterface',
    //        'supportsQuoting',
    //        'supports',
    //        ['quote'],
    //    ),
    //    new MethodCallToAnotherMethodCallWithArguments(
    //        'Cake\Database\DriverInterface',
    //        'supportsSavepoints',
    //        'supports',
    //        ['savepoint']
    //    ),
    //]);
};
