<?php
declare(strict_types=1);

use Cake\Upgrade\Rector\Cake6\ConditionOperatorsToPredicatesRector;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\MethodCall\RenameMethodRector;
use Rector\Renaming\ValueObject\MethodCallRename;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rule(ConditionOperatorsToPredicatesRector::class);

    $rectorConfig->ruleWithConfiguration(RenameMethodRector::class, [
        new MethodCallRename('Cake\Database\Expression\QueryExpression', 'eq', 'equals'),
        new MethodCallRename('Cake\Database\Expression\QueryExpression', 'notEq', 'notEquals'),
        new MethodCallRename('Cake\Database\Expression\QueryExpression', 'gt', 'greaterThan'),
        new MethodCallRename('Cake\Database\Expression\QueryExpression', 'gte', 'greaterThanOrEquals'),
        new MethodCallRename('Cake\Database\Expression\QueryExpression', 'lt', 'lessThan'),
        new MethodCallRename('Cake\Database\Expression\QueryExpression', 'lte', 'lessThanOrEquals'),
    ]);
};
