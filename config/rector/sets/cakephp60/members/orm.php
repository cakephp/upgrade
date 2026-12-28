<?php
declare(strict_types=1);

return [
    'properties' => [
        'Cake\ORM\Association' => [
            '_name', '_className', '_bindingKey', '_foreignKey', '_conditions',
            '_dependent', '_cascadeCallbacks', '_sourceTable', '_targetTable',
            '_joinType', '_propertyName', '_strategy', '_finder', '_validStrategies',
        ],
        'Cake\ORM\Association\BelongsToMany' => [
            '_junctionTable', '_junctionTableName', '_junctionAssociationName', '_junctionProperty',
            '_targetConditions', '_junctionConditions', '_saveStrategy', '_targetForeignKey',
            '_through', '_validStrategies', '_junctionConditions', '_sort',
        ],
        'Cake\ORM\Association\HasMany' => ['_saveStrategy', '_sort'],

        'Cake\ORM\AssociationCollection' => ['_items'],

        'Cake\ORM\Behavior' => ['_table', '_reflectionCache', '_defaultConfig'],
        'Cake\ORM\BehaviorRegistry' => ['_table', '_finderMap', '_methodMap'],
        'Cake\ORM\Behavior\CounterCacheBehavior' => ['_ignoreDirty'],
        'Cake\ORM\Behavior\TimestampBehavior' => ['_ts'],
        'Cake\ORM\Behavior\TreeBehavior' => ['_primaryKey'],
        'Cake\ORM\Behavior\Translate\EavStrategy' => ['_defaultConfig'],
        'Cake\ORM\Behavior\Translate\ShadowTableStrategy' => ['_defaultConfig'],

        'Cake\ORM\EagerLoadable' => [
            '_name', '_associations', '_instance', '_config', '_aliasPath',
            '_propertyPath', '_canBeJoined', '_forMatching', '_targetProperty',
        ],
        'Cake\ORM\EagerLoader' => [
            '_containments', '_normalized', '_containOptions', '_loadExternal',
            '_aliasList', '_matching', '_joinsMap', '_autoFields',
        ],

        'Cake\ORM\Exception\PersistenceFailedException' => ['_entity'],

        'Cake\ORM\Locator\LocatorAwareTrait' => ['_tableLocator'],
        'Cake\ORM\Locator\TableLocator' => ['_config', '_fallbacked'],

        'Cake\ORM\Marshaller' => ['_table'],

        'Cake\ORM\Query\CommonQueryTrait' => ['_repository'],
        'Cake\ORM\Query\SelectQuery' => [
            '_results', '_hasFields', '_autoFields', '_hydrate', '_counter', '_eagerLoader', '_eagerLoaded',
            '_beforeFindFired', '_resultsCount', '_mapReduce', '_formatters', '_cache', '_options',
        ],

        'Cake\ORM\Rule\ExistsIn' => ['_fields', '_repository', '_options'],
        'Cake\ORM\Rule\IsUnique' => ['_fields', '_options'],
        'Cake\ORM\Rule\LinkConstraint' => ['_association', '_requiredLinkState'],
        'Cake\ORM\Rule\ValidCount' => ['_field'],

        'Cake\ORM\Table' => [
            '_table', '_alias', '_connection', '_schema', '_primaryKey', '_displayField',
            '_associations', '_behaviors', '_entityClass', '_registryAlias',
        ],
    ],
    'methods' => [
        'Cake\ORM\AssociationsNormalizerTrait' => ['_normalizeAssociations', '_shouldExtractAssociations', '_extractAssociations'],
        'Cake\ORM\AssociationCollection' => ['_saveAssociations', '_save'],
        'Cake\ORM\EagerLoader' => [
            '_reformatContain', '_normalizeContain', '_fixStrategies',
            '_correctStrategy', '_resolveJoins', '_buildAssociationsMap',
            '_collectKeys', '_groupKeys',
        ],
        'Cake\ORM\LazyEagerLoader' => ['_getQuery', '_getPropertyMap', '_injectResults'],
        'Cake\ORM\Marshaller' => [
            '_buildPropertyMap', '_validate', '_prepareDataAndOptions', '_marshalAssociation',
            '_belongsToMany', '_loadAssociatedByIds', '_mergeAssociation', '_mergeBelongsToMany',
            '_mergeJoinData',
        ],
        'Cake\ORM\Table' => [
            '_setFieldMatchers', '_executeTransaction', '_transactionCommitted',
            '_processFindOrCreate', '_getFindOrCreateQuery', '_processSave',
            '_onSaveSuccess', '_insert', '_newId', '_update', '_processDelete', '_dynamicFinder',
        ],

        // Behaviors
        'Cake\ORM\Behavior' => ['_resolveMethodAliases', '_reflectionCache'],
        'Cake\ORM\BehaviorRegistry' => ['_getMethods'],
        'Cake\ORM\Behavior\TreeBehavior' => [
            '_setChildrenLevel', '_setParent', '_setAsRoot', '_unmarkInternalTree',
            '_getNode', '_recoverTree', '_getMax', '_sync', '_scope', '_ensureFields', '_getPrimaryKey',
        ],
        'Cake\ORM\Behavior\CounterCacheBehavior' => [
            '_processAssociations', '_processAssociation', '_shouldUpdateCount', '_getCount',
        ],
        'Cake\ORM\Behavior\TimestampBehavior' => ['_updateField'],

        // Associations
        'Cake\ORM\Association' => [
            '_propertyName', '_options', '_appendNotMatching',
            '_dispatchBeforeFind', '_appendFields', '_formatAssociationResults',
            '_bindNewAssociations', '_joinCondition', '_extractFinder',
        ],
        'Cake\ORM\Association\HasMany' => [
            '_saveTarget', '_unlinkAssociated', '_foreignKeyAcceptsNull',
        ],
        'Cake\ORM\Association\BelongsToMany' => [
            '_generateTargetAssociations', '_generateSourceAssociations',
            '_generateJunctionAssociations', '_saveTarget', '_saveLinks',
            '_appendJunctionJoin', '_diffLinks', '_checkPersistenceStatus',
            '_collectJointEntities', '_junctionAssociationName', '_junctionTableName',
        ],

        // Loaders
        'Cake\ORM\Association\Loader\SelectLoader' => [
            '_defaultOptions', '_buildQuery', '_extractFinder',
            '_assertFieldsPresent', '_addFilteringJoin', '_addFilteringCondition',
            '_createTupleCondition', '_linkField', '_buildSubquery',
            '_subqueryFields', '_buildResultMap', '_resultInjector',
            '_multiKeysInjector', '_rewriteJoinIdentifier',
        ],

        // Locators
        'Cake\ORM\Locator\TableLocator' => ['_getClassName', '_create'],

        // Query
        'Cake\ORM\Query\SelectQuery' => [
            '_dirty', '_addAssociationsToTypeMap',
            '_performCount', '_transformQuery',
            '_addDefaultFields', '_addDefaultSelectTypes',
        ],

        // Rules
        'Cake\ORM\RulesChecker' => ['_addLinkConstraintRule', '_addError'],
        'Cake\ORM\Rule\LinkConstraint' => ['_aliasFields', '_buildConditions', '_countLinks'],
        'Cake\ORM\Rule\IsUnique' => ['_alias'],
        'Cake\ORM\Rule\ExistsIn' => ['_fieldsAreNull'],

    ],
    'renames' => [
        'Cake\ORM\Table' => [
            '_saveMany' => 'doSaveMany',
            '_deleteMany' => 'doDeleteMany',
        ],
        'Cake\ORM\Behavior\TreeBehavior' => [
            '_moveUp' => 'doMoveUp',
            '_moveDown' => 'doMoveDown',
            '_removeFromTree' => 'doRemoveFromTree',
        ],
        'Cake\ORM\Association\HasMany' => [
            '_unlink' => 'doUnlink',
        ],
        'Cake\ORM\Query\SelectQuery' => [
            '_decorateResults' => 'ormDecorateResults',
            '_execute' => 'ormExecute',
        ],
    ],
];
