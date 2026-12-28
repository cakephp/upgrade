<?php
declare(strict_types=1);

return [
    'properties' => [
        'Cake\Datasource\Paging\NumericPaginator' => ['_defaultConfig'],
        'Cake\Datasource\FactoryLocator' => ['_modelFactories'],
        'Cake\Datasource\RulesAwareTrait' => ['_rulesChecker'],
        'Cake\Datasource\RulesChecker' => [
            '_rules', '_createRules', '_updateRules', '_deleteRules', '_options', '_useI18n',
        ],
        'Cake\Datasource\QueryCacher' => ['_key', '_config'],
        'Cake\Datasource\ModelAwareTrait' => ['_modelFactories', '_modelType'],
        'Cake\Datasource\ConnectionManager' => ['_dsnClassMap', '_registry', '_aliasMap'],
        'Cake\Datasource\EntityTrait' => [
            '_original', '_originalFields', '_hidden', '_virtual', '_dirty',
            '_accessors', '_new', '_errors', '_invalid', '_registryAlias', '_hasBeenVisited',
        ],
    ],
    'methods' => [
        'Cake\Datasource\QueryCacher' => ['_resolveKey', '_resolveCacher'],
        'Cake\Datasource\EntityTrait' => [
            '_accessor', '_nestedErrors', '_readHasErrors', '_readError',
        ],
        'Cake\Datasource\ModelAwareTrait' => ['_setModelClass'],
        'Cake\Datasource\Paging\NumericPaginator' => ['_removeAliases', '_prefix'],
        'Cake\Datasource\RulesChecker' => ['_checkRules', '_addError'],
    ],
];
