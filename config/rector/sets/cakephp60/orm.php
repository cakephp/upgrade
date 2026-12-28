<?php
declare(strict_types=1);

use Cake\Upgrade\Rector\Cake6\BindAssociationSourceRector;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\MethodCall\RenameMethodRector;
use Rector\Renaming\Rector\PropertyFetch\RenamePropertyRector;
use Rector\Renaming\ValueObject\MethodCallRename;
use Rector\Renaming\ValueObject\RenameProperty;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rule(BindAssociationSourceRector::class);

    // Changes related to the accessible => patchable rename
    $rectorConfig->ruleWithConfiguration(RenameMethodRector::class, [
        new MethodCallRename('Cake\Datasource\EntityInterface', 'setAccess', 'setPatchable'),
        new MethodCallRename('Cake\Datasource\EntityInterface', 'getAccessible', 'getPatchable'),
        new MethodCallRename('Cake\Datasource\EntityInterface', 'isAccessible', 'isPatchable'),
    ]);

    $rectorConfig->ruleWithConfiguration(RenamePropertyRector::class, [
        new RenameProperty('Cake\ORM\Entity', '_accessible', 'patchable'),
        // View::$_helpers conflicts with View::$helpers (config array), so rename to $helperRegistry
        new RenameProperty('Cake\View\View', '_helpers', 'helperRegistry'),
        // Entity::$_fields became $dynamicFields, not $fields
        // @see https://github.com/cakephp/cakephp/pull/19381
        new RenameProperty('Cake\ORM\Entity', '_fields', 'dynamicFields'),
        new RenameProperty('Cake\Datasource\EntityTrait', '_fields', 'dynamicFields'),
    ]);
};
