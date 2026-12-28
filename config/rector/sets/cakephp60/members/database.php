<?php
declare(strict_types=1);

return [
    'properties' => [
        'Cake\Database\Connection' => [
            '_config', '_transactionLevel', '_transactionStarted', '_useSavePoints', '_schemaCollection',
        ],

        'Cake\Database\Driver' => [
            '_config', '_baseConfig', '_autoQuoting', '_startQuote', '_endQuote', '_version', '_schemaDialect',
        ],
        'Cake\Database\Driver\Sqlite' => ['_supportsWindowFunctions', '_dateParts'],

        'Cake\Database\Expression\BetweenExpression' => ['_from', '_to', '_type', '_not'],
        'Cake\Database\Expression\ComparisonExpression' => [
            '_value', '_type', '_operator', '_isMultiple', '_valueExpressions',
        ],
        'Cake\Database\Expression\FieldTrait' => ['_field'],
        'Cake\Database\Expression\FunctionExpression' => ['_name'],
        'Cake\Database\Expression\IdentifierExpression' => ['_identifier'],
        'Cake\Database\Expression\OrderClauseExpression' => ['_direction'],
        'Cake\Database\Expression\QueryExpression' => ['_conjunction', '_conditions'],
        'Cake\Database\Expression\UnaryExpression' => ['_operator', '_value'],
        'Cake\Database\Expression\ValuesExpression' => ['_values', '_columns', '_query', '_castedExpressions'],
        'Cake\Database\Expression\WhenThenExpression' => ['_typeMap'],

        'Cake\Database\TypeMapTrait' => ['_typeMap'],
        'Cake\Database\Query' => [
            '_connection', '_type', '_parts', '_dirty', '_statement', '_valueBinder', '_functionsBuilder',
        ],

        'Cake\Database\SchemaCache' => ['_schema'],
        'Cake\Database\Schema\Collection' => ['_connection', '_dialect'],
        'Cake\Database\Schema\SchemaDialect' => ['_driver'],
        'Cake\Database\Schema\SqliteSchemaDialect' => ['_hasSequences'],
        'Cake\Database\Schema\TableSchema' => [
            '_table', '_columns', '_typeMap', '_indexes', '_constraints', '_options', '_temporary', '_columnKeys',
            '_columnExtras', '_indexKeys', '_validIndexTypes', '_validConstraintTypes', '_validForeignKeyActions',
        ],

        'Cake\Database\Statement\Statement' => ['_driver'],

        'Cake\Database\TypeFactory' => ['_types', '_builtTypes'],
        'Cake\Database\TypeMap' => ['_defaults', '_types'],

        'Cake\Database\Type\BaseType' => ['_name'],
        'Cake\Database\Type\DateTimeType' => [
            '_format', '_marshalFormats', '_useLocaleMarshal', '_localeMarshalFormat', '_className',
        ],
        'Cake\Database\Type\DateType' => [
            '_format', '_marshalFormats', '_useLocaleMarshal', '_localeMarshalFormat', '_className',
        ],
        'Cake\Database\Type\DecimalType' => ['_useLocaleParser'],
        'Cake\Database\Type\FloatType' => ['_useLocaleParser'],
        'Cake\Database\Type\JsonType' => ['_encodingOptions', '_decodingOptions'],
        'Cake\Database\Type\TimeType' => ['_format', '_useLocaleMarshal', '_localeMarshalFormat', '_className'],

        'Cake\Database\QueryCompiler' => [
            '_templates', '_selectParts', '_updateParts', '_deleteParts', '_insertParts', '_quotedSelectAliases',
        ],

        'Cake\Database\Query\SelectQuery' => ['_resultDecorators', '_results', '_selectTypeMap'],

        'Cake\Database\TypedResultTrait' => ['_returnType'],
        'Cake\Database\ValueBinder' => ['_bindings', '_bindingsCount'],

    ],
    'methods' => [
        'Cake\Database\IdentifierQuoter' => [
            '_quoteParts', '_basicQuoter',
            '_quoteJoins', '_quoteSelect',
            '_quoteDelete', '_quoteInsert',
            '_quoteUpdate', '_quoteComparison',
            '_quoteOrderBy', '_quoteIdentifierExpression',
        ],
        'Cake\Database\Query' => [
            '_makeJoin', '_expressionsVisitor', '_conjugate', '_dirty',
        ],

        // Expressions
        'Cake\Database\Expression\BetweenExpression' => ['_bindValue'],
        'Cake\Database\Expression\ComparisonExpression' => [
            '_stringExpression', '_bindValue', '_flattenValue', '_collectExpressions',
        ],
        'Cake\Database\Expression\TupleComparison' => ['_stringifyValues', '_traverseValue'],
        'Cake\Database\Expression\QueryExpression' => [
            '_addConditions', '_parseCondition', '_calculateType',
        ],
        'Cake\Database\Expression\ValuesExpression' => ['_columnNames', '_processExpressions'],

        // Drivers
        'Cake\Database\Driver' => [
            '_expressionTranslators', '_selectQueryTranslator',
            '_transformDistinct', '_deleteQueryTranslator',
            '_updateQueryTranslator', '_removeAliasesFromConditions',
            '_insertQueryTranslator',
        ],
        'Cake\Database\Driver\Postgres' => [
            '_transformIdentifierExpression', '_transformFunctionExpression',
            '_transformStringExpression', '_transformStringAggExpression',

        ],
        'Cake\Database\Driver\Sqlite' => ['_transformFunctionExpression', '_transformStringAggExpression'],
        'Cake\Database\Driver\Sqlserver' => [
            '_pagingSubquery', '_transformFunctionExpression', '_transformStringAggExpression',
        ],
        'Cake\Database\Driver\TupleComparisonTranslatorTrait' => [
            '_transformTupleComparison',
        ],

        // Compilers
        'Cake\Database\QueryCompiler' => [
            '_sqlCompiler', '_buildWithPart', '_buildSelectPart',
            '_buildFromPart', '_buildJoinPart', '_buildWindowPart',
            '_buildSetPart', '_buildSetOperationPart',
            '_buildIntersectPart', '_buildUnionPart', '_buildInsertPart',
            '_buildValuesPart', '_buildUpdatePart', '_buildModifierPart',
            '_stringifyExpressions', '_buildExceptPart', '_buildOptimizerHintPart',
        ],
        'Cake\Database\PostgresCompiler' => ['_buildHavingPart'],
        'Cake\Database\SqlserverCompiler' => ['_buildLimitPart', '_buildHavingPart'],

        // Types
        'Cake\Database\Type\ExpressionTypeCasterTrait' => ['_castToExpression', '_requiresToExpressionCasting'],
        'Cake\Database\Type\FloatType' => ['_parseValue'],
        'Cake\Database\Type\DateType' => ['_parseValue', '_parseLocaleValue'],
        'Cake\Database\Type\DateTimeType' => ['_parseValue', '_parseLocaleValue'],
        'Cake\Database\Type\DecimalType' => ['_parseValue', '_parseLocaleValue'],
        'Cake\Database\Type\TimeType' => ['_parseTimeValue', '_parseLocalTimeValue'],

        // Schema
        'Cake\Database\Schema\TableSchema' => ['_checkForeignKey'],
        'Cake\Database\Schema\SchemaDialect' => [
            '_foreignOnClause', '_convertOnClause', '_convertConstraintColumns',
            '_getTypeSpecificColumnSql', '_applyTypeSpecificColumnConversion',
        ],
        'Cake\Database\Schema\SqliteSchemaDialect' => [
            '_convertColumn', '_defaultValue',
        ],
        'Cake\Database\Schema\SqlserverSchemaDialect' => [
            '_convertColumn', '_defaultValue', '_keySql',
        ],
        'Cake\Database\Schema\MysqlSchemaDialect' => [
            '_convertColumn', '_keySql',
        ],
        'Cake\Database\Schema\PostgresSchemaDialect' => [
            '_convertColumn', '_keySql', '_defaultValue', '_convertConstraint',
        ],
    ],
];
