<?php
declare(strict_types=1);

use Cake\Upgrade\Rector\Cake6\AddInheritedConstantTypeRector;
use Cake\Upgrade\Rector\Cake6\BinaryColumnToVarbinaryRector;
use Cake\Upgrade\Rector\Cake6\BindAssociationSourceRector;
use Cake\Upgrade\Rector\Cake6\BreadcrumbsHelperTitleToContentRector;
use Cake\Upgrade\Rector\Cake6\ChangeContainerReturnTypeRector;
use Cake\Upgrade\Rector\Cake6\ConditionOperatorsToPredicatesRector;
use Cake\Upgrade\Rector\Cake6\ConsoleArgumentRector;
use Cake\Upgrade\Rector\Cake6\DsnClassMapRector;
use Cake\Upgrade\Rector\Cake6\EventManagerOnRector;
use Cake\Upgrade\Rector\Cake6\ExceptionHeaderRector;
use Cake\Upgrade\Rector\Cake6\RemoveAssignmentFromVoidMethodRector;
use Cake\Upgrade\Rector\Cake6\RemoveLegacyEscapeTitleRector;
use Cake\Upgrade\Rector\Cake6\RenameAccessibleFieldsRector;
use Cake\Upgrade\Rector\Cake6\RenameHelperTemplatesRector;
use Cake\Upgrade\Rector\Cake6\ReplaceCommandArgsIoWithPropertiesRector;
use Cake\Upgrade\Rector\Cake6\RestoreTextInsertDelimitersRector;
use Cake\Upgrade\Rector\Cake6\RouteBuilderToCallbackFirstRector;
use Cake\Upgrade\Rector\Cake6\RouteTargetRector;
use Cake\Upgrade\Rector\Cake6\TranslationToGetOrCreateTranslationRector;
use Cake\Upgrade\Rector\Cake6\UseQuarterRangeRector;
use Cake\Upgrade\Rector\Cake6\ValidationTimingToWhenRector;
use Cake\Upgrade\Rector\Cake6\ViewTableCellsRector;
use Cake\Upgrade\Rector\Cake6\VoidMethod;
use Cake\Upgrade\Rector\Cake6\WidenTableConditionsRector;
use PHPStan\Type\ArrayType;
use PHPStan\Type\BooleanType;
use PHPStan\Type\MixedType;
use PHPStan\Type\NullType;
use PHPStan\Type\ObjectType;
use PHPStan\Type\StringType;
use PHPStan\Type\UnionType;
use PHPStan\Type\VoidType;
use Rector\Arguments\NodeAnalyzer\ArgumentAddingScope;
use Rector\Arguments\Rector\ClassMethod\ArgumentAdderRector;
use Rector\Arguments\ValueObject\ArgumentAdder;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\MethodCall\RenameMethodRector;
use Rector\Renaming\Rector\Name\RenameClassRector;
use Rector\Renaming\Rector\PropertyFetch\RenamePropertyRector;
use Rector\Renaming\ValueObject\MethodCallRename;
use Rector\Renaming\ValueObject\RenameProperty;
use Rector\StaticTypeMapper\ValueObject\Type\SimpleStaticType;
use Rector\TypeDeclaration\Rector\ClassMethod\AddParamTypeDeclarationRector;
use Rector\TypeDeclaration\Rector\ClassMethod\AddReturnTypeDeclarationRector;
use Rector\TypeDeclaration\ValueObject\AddParamTypeDeclaration;
use Rector\TypeDeclaration\ValueObject\AddReturnTypeDeclaration;

# @see https://book.cakephp.org/6/en/appendices/6-0-migration-guide.html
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

    // EventManager::on() signature change
    $rectorConfig->rule(EventManagerOnRector::class);

    $rectorConfig->rule(ReplaceCommandArgsIoWithPropertiesRector::class);

    $rectorConfig->rule(RouteTargetRector::class);

    // RouteBuilder argument reordering
    $rectorConfig->rule(RouteBuilderToCallbackFirstRector::class);

    // TranslateTrait::translation() became a pure getter, use getOrCreateTranslation() for create-on-access
    // @see https://github.com/cakephp/cakephp/pull/19251
    $rectorConfig->rule(TranslationToGetOrCreateTranslationRector::class);

    // @see https://github.com/cakephp/cakephp/pull/19912
    $rectorConfig->rule(ValidationTimingToWhenRector::class);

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

    $rectorConfig->rule(ChangeContainerReturnTypeRector::class);

    // ===== Dependency injection: league/container is gone, use Cake\Container =====
    // @see https://github.com/cakephp/cakephp/pull/19559
    $containerClasses = [
        'Argument\ArgumentInterface',
        'Argument\ArgumentResolverInterface',
        'Argument\ArgumentResolverTrait',
        'Argument\DefaultValueArgument',
        'Argument\DefaultValueInterface',
        'Argument\Literal\ArrayArgument',
        'Argument\Literal\BooleanArgument',
        'Argument\Literal\CallableArgument',
        'Argument\Literal\FloatArgument',
        'Argument\Literal\IntegerArgument',
        'Argument\Literal\ObjectArgument',
        'Argument\Literal\StringArgument',
        'Argument\LiteralArgument',
        'Argument\LiteralArgumentInterface',
        'Argument\ResolvableArgument',
        'Argument\ResolvableArgumentInterface',
        'Container',
        'ContainerAwareInterface',
        'ContainerAwareTrait',
        'Definition\Definition',
        'Definition\DefinitionAggregate',
        'Definition\DefinitionAggregateInterface',
        'Definition\DefinitionInterface',
        'Exception\ContainerException',
        'Exception\NotFoundException',
        'Inflector\Inflector',
        'Inflector\InflectorAggregate',
        'Inflector\InflectorAggregateInterface',
        'Inflector\InflectorInterface',
        'ReflectionContainer',
        'ServiceProvider\AbstractServiceProvider',
        'ServiceProvider\BootableServiceProviderInterface',
        'ServiceProvider\ServiceProviderAggregate',
        'ServiceProvider\ServiceProviderAggregateInterface',
        'ServiceProvider\ServiceProviderInterface',
    ];
    $containerRenames = [
        'Cake\Core\Container' => 'Cake\Container\Container',
        'Cake\Core\ContainerInterface' => 'Cake\Container\ContainerInterface',
        'Cake\Core\ServiceProvider' => 'Cake\Container\ServiceProvider',
        'Cake\Container\DefinitionContainerInterface' => 'Cake\Container\ContainerInterface',
        'League\Container\DefinitionContainerInterface' => 'Cake\Container\ContainerInterface',
    ];
    foreach ($containerClasses as $containerClass) {
        $containerRenames['League\\Container\\' . $containerClass] = 'Cake\\Container\\' . $containerClass;
    }
    $rectorConfig->ruleWithConfiguration(RenameClassRector::class, $containerRenames);

    $rectorConfig->rule(AddInheritedConstantTypeRector::class);

    // Controller callbacks now declare a void return type
    // @see https://github.com/cakephp/cakephp/pull/18660
    $rectorConfig->ruleWithConfiguration(AddReturnTypeDeclarationRector::class, [
        new AddReturnTypeDeclaration('Cake\Controller\Controller', 'beforeFilter', new VoidType()),
        new AddReturnTypeDeclaration('Cake\Controller\Controller', 'beforeRender', new VoidType()),
        new AddReturnTypeDeclaration('Cake\Controller\Controller', 'afterFilter', new VoidType()),
        new AddReturnTypeDeclaration('Cake\Controller\Controller', 'beforeRedirect', new VoidType()),
    ]);

    $rectorConfig->rule(RenameAccessibleFieldsRector::class);

    $rectorConfig->rule(UseQuarterRangeRector::class);

    // Move enums to Enum namespace without suffix
    // @see https://github.com/cakephp/cakephp/pull/19330
    // @see https://github.com/cakephp/cakephp/pull/19348
    $rectorConfig->ruleWithConfiguration(RenameClassRector::class, [
        'Cake\Database\DriverFeatureEnum' => 'Cake\Database\Enum\DriverFeature',
        'Cake\Http\Cookie\SameSiteEnum' => 'Cake\Http\Cookie\Enum\SameSite',
        // Console helpers moved namespace in 5.4, the Cake\Command\Helper namespace is gone in 6.0
        'Cake\Command\Helper\BannerHelper' => 'Cake\Console\Helper\BannerHelper',
        'Cake\Command\Helper\ProgressHelper' => 'Cake\Console\Helper\ProgressHelper',
        'Cake\Command\Helper\TableHelper' => 'Cake\Console\Helper\TableHelper',
        'Cake\Command\Helper\TreeHelper' => 'Cake\Console\Helper\TreeHelper',
    ]);

    // Related method rename for SameSite enum
    $rectorConfig->ruleWithConfiguration(RenameMethodRector::class, [
        new MethodCallRename('Cake\Http\Cookie\Cookie', 'resolveSameSiteEnum', 'resolveSameSite'),
    ]);

    // ===== Http package: CakePHP's own PSR-7 implementations replace laminas/diactoros =====
    // @see https://github.com/cakephp/cakephp/pull/19691
    $rectorConfig->ruleWithConfiguration(RenameClassRector::class, [
        'Laminas\Diactoros\Uri' => 'Cake\Http\Uri',
        'Laminas\Diactoros\Stream' => 'Cake\Http\Stream',
        'Laminas\Diactoros\UploadedFile' => 'Cake\Http\UploadedFile',
        'Laminas\Diactoros\Response\RedirectResponse' => 'Cake\Http\Response\RedirectResponse',
        'Laminas\Diactoros\MessageTrait' => 'Cake\Http\MessageTrait',
    ]);

    $rectorConfig->ruleWithConfiguration(RenameMethodRector::class, [
        new MethodCallRename('Cake\Http\Client\Response', 'cookies', 'getCookies'),
    ]);

    // PSR-17 factories, the HTTP client and messages now declare narrower return types.
    // Overriding methods need compatible return types.
    $rectorConfig->ruleWithConfiguration(AddReturnTypeDeclarationRector::class, [
        new AddReturnTypeDeclaration('Cake\Http\RequestFactory', 'createRequest', new ObjectType('Cake\Http\Client\Request')),
        new AddReturnTypeDeclaration('Cake\Http\ResponseFactory', 'createResponse', new ObjectType('Cake\Http\Response')),
        new AddReturnTypeDeclaration('Cake\Http\ServerRequestFactory', 'createServerRequest', new ObjectType('Cake\Http\ServerRequest')),
        new AddReturnTypeDeclaration('Cake\Http\StreamFactory', 'createStream', new ObjectType('Cake\Http\Stream')),
        new AddReturnTypeDeclaration('Cake\Http\StreamFactory', 'createStreamFromFile', new ObjectType('Cake\Http\Stream')),
        new AddReturnTypeDeclaration('Cake\Http\StreamFactory', 'createStreamFromResource', new ObjectType('Cake\Http\Stream')),
        new AddReturnTypeDeclaration('Cake\Http\UploadedFileFactory', 'createUploadedFile', new ObjectType('Cake\Http\UploadedFile')),
        new AddReturnTypeDeclaration('Cake\Http\UriFactory', 'createUri', new ObjectType('Cake\Http\Uri')),
        new AddReturnTypeDeclaration('Cake\Http\Client', 'sendRequest', new ObjectType('Cake\Http\Client\Response')),
        new AddReturnTypeDeclaration('Cake\Http\Client', 'createAuth', new ObjectType('Cake\Http\Client\Auth\AuthenticationInterface')),
    ]);

    // MessageTrait / request methods of the CakePHP messages now return static instead of the PSR interfaces
    $httpMessageStaticMethods = [
        'Cake\Http\Response' => ['withProtocolVersion', 'withHeader', 'withAddedHeader', 'withoutHeader', 'withBody'],
        'Cake\Http\Client\Response' => ['withProtocolVersion', 'withHeader', 'withAddedHeader', 'withoutHeader', 'withBody'],
        'Cake\Http\Client\Request' => [
            'withProtocolVersion', 'withHeader', 'withAddedHeader', 'withoutHeader', 'withBody',
            'withRequestTarget', 'withMethod', 'withUri',
        ],
    ];
    foreach ($httpMessageStaticMethods as $className => $methods) {
        foreach ($methods as $method) {
            $rectorConfig->ruleWithConfiguration(AddReturnTypeDeclarationRector::class, [
                new AddReturnTypeDeclaration($className, $method, new SimpleStaticType($className)),
            ]);
        }
    }

    // Client request data is now limited to array|string|null
    $clientDataType = new UnionType([new ArrayType(new MixedType(), new MixedType()), new StringType(), new NullType()]);
    $rectorConfig->ruleWithConfiguration(AddParamTypeDeclarationRector::class, [
        new AddParamTypeDeclaration('Cake\Http\Client', 'createRequest', 2, $clientDataType),
        new AddParamTypeDeclaration('Cake\Http\Client', 'doRequest', 2, $clientDataType),
        // The stream adapter now also accepts live response streams
        new AddParamTypeDeclaration(
            'Cake\Http\Client\Adapter\Stream',
            'createResponses',
            1,
            new UnionType([new StringType(), new ObjectType('Psr\Http\Message\StreamInterface')]),
        ),
        new AddParamTypeDeclaration(
            'Cake\Http\Client\Adapter\Stream',
            'buildResponse',
            1,
            new UnionType([new StringType(), new ObjectType('Psr\Http\Message\StreamInterface')]),
        ),
    ]);

    $rectorConfig->rule(ExceptionHeaderRector::class);

    // ResponseEmitter::emit() got a new optional $bodyIsRange parameter, add it to overriding methods
    $rectorConfig->ruleWithConfiguration(ArgumentAdderRector::class, [
        new ArgumentAdder(
            'Cake\Http\ResponseEmitter',
            'emit',
            1,
            'bodyIsRange',
            null,
            new UnionType([new BooleanType(), new NullType()]),
            ArgumentAddingScope::SCOPE_CLASS_METHOD,
        ),
    ]);

    $rectorConfig->ruleWithConfiguration(ArgumentAdderRector::class, [
        new ArgumentAdder(
            'Cake\Collection\CollectionInterface',
            'groupBy',
            1,
            'preserveKeys',
            false,
            new BooleanType(),
            ArgumentAddingScope::SCOPE_CLASS_METHOD,
        ),
    ]);

    // ===== Remove underscores from property names =====

    $map = [
        'Cache' => [
            'Cake\Cache\Cache' => ['_enabled', '_groups', '_registry', '_dsnClassMap'],
            'Cake\Cache\CacheEngine' => ['_groupPrefix', '_defaultConfig'],
            'Cake\Cache\Engine\ApcuEngine' => ['_compiledGroupNames'],
            'Cake\Cache\Engine\FileEngine' => ['_File', '_init', '_defaultConfig'],
            'Cake\Cache\Engine\MemcachedEngine' => [
                '_Memcached', '_serializers', '_compiledGroupNames', '_defaultConfig',
            ],
            'Cake\Cache\Engine\RedisEngine' => ['_Redis', '_defaultConfig'],
        ],
        'Collection' => [
            'Cake\Collection\Iterator\BufferedIterator' => [
                '_buffer', '_index', '_current', '_key', '_started', '_finished',
            ],
            'Cake\Collection\Iterator\ExtractIterator' => ['_extractor'],
            'Cake\Collection\Iterator\FilterIterator' => ['_callback'],
            'Cake\Collection\Iterator\InsertIterator' => ['_values', '_validValues', '_path', '_target'],
            'Cake\Collection\Iterator\MapReduce' => [
                '_intermediate', '_result', '_executed', '_data', '_mapper', '_reducer', '_counter',
            ],
            'Cake\Collection\Iterator\NestIterator' => ['_nestKey'],
            'Cake\Collection\Iterator\ReplaceIterator' => ['_callback', '_innerIterator'],
            'Cake\Collection\Iterator\StoppableIterator' => ['_condition', '_innerIterator'],
            'Cake\Collection\Iterator\TreeIterator' => ['_mode'],
            'Cake\Collection\Iterator\TreePrinter' => ['_key', '_value', '_current', '_spacer'],
            'Cake\Collection\Iterator\UnfoldIterator' => ['_unfolder', '_innerIterator'],
            'Cake\Collection\Iterator\ZipIterator' => ['_callback', '_iterators'],
        ],
        'Command' => [
            // Pre 5.4 location, kept for apps upgrading straight from 5.3 or older
            'Cake\Command\Helper\ProgressHelper' => ['_progress', '_total', '_width'],
            'Cake\Command\I18nExtractCommand' => [
                '_paths', '_files', '_merge', '_file', '_storage', '_tokens', '_translations',
                '_output', '_exclude', '_extractCore', '_markerError', '_countMarkerError',
            ],
            'Cake\Command\ServerCommand' => ['_host', '_port', '_documentRoot', '_iniPath'],
        ],
        'Console' => [
            'Cake\Console\Helper\TableHelper' => ['_defaultConfig'],
            'Cake\Console\Helper\TreeHelper' => ['_defaultConfig'],
            'Cake\Console\Helper\ProgressHelper' => ['_progress', '_total', '_width'],
            'Cake\Console\TestSuite\ConsoleIntegrationTestTrait' => ['_exitCode', '_out', '_err', '_in'],
            'Cake\Console\TestSuite\StubConsoleOutput' => ['_out'],
            'Cake\Console\ConsoleInput' => ['_input', '_canReadline'],
            'Cake\Console\ConsoleInputArgument' => [
                '_name', '_help', '_required', '_choices', '_default', '_separator',
            ],
            'Cake\Console\ConsoleInputOption' => [
                '_name', '_short', '_help', '_boolean', '_default', '_multiple', '_choices', '_separator',
            ],
            'Cake\Console\ConsoleIo' => ['_out', '_err', '_in', '_helpers', '_level', '_lastWritten'],
            'Cake\Console\ConsoleOptionParser' => [
                '_description', '_epilog', '_options', '_shortOptions', '_args', '_command', '_tokens',
            ],
            'Cake\Console\ConsoleOutput' => [
                '_output', '_outputAs', '_foregroundColors', '_backgroundColors', '_options', '_styles',
            ],
            'Cake\Console\Helper' => ['_io', '_defaultConfig'],
            'Cake\Console\HelperRegistry' => ['_io'],
            'Cake\Console\HelpFormatter' => ['_maxArgs', '_maxOptions', '_parser', '_alias'],
        ],
        'Controller' => [
            'Cake\Controller\Component\FlashComponent' => ['_defaultConfig'],
            'Cake\Controller\Component\FormProtectionComponent' => ['_defaultConfig'],
            'Cake\Controller\ComponentRegistry' => ['_Controller'],
            'Cake\Controller\Controller' => ['_components'],
            'Cake\Controller\Component' => ['_registry', '_defaultConfig'],
        ],
        'Core' => [
            'Cake\Core\Configure\Engine\IniConfig' => ['_extension', '_section'],
            'Cake\Core\Configure\Engine\JsonConfig' => ['_extension'],
            'Cake\Core\Configure\Engine\PhpConfig' => ['_extension'],
            'Cake\Core\Configure\FileConfigTrait' => ['_path'],
            'Cake\Core\Exception\CakeException' => ['_attributes', '_messageTemplate', '_defaultCode'],
            'Cake\Core\TestSuite\ContainerStubTrait' => ['_appClass', '_appArgs'],
            'Cake\Core\Configure' => ['_values', '_engines', '_hasIniSet'],
            'Cake\Core\InstanceConfigTrait' => ['_config', '_configInitialized', '_defaultConfig'],
            'Cake\Core\ObjectRegistry' => ['_loaded'],
            'Cake\Core\StaticConfigTrait' => ['_config', '_dsnClassMap', '_registry'],
        ],
        'Database' => [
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
        'Datasource' => [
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
        'Error' => [
            'Cake\Error\Debugger' => ['_defaultConfig', '_data'],
            'Cake\Error\ErrorLogger' => ['_defaultConfig'],
            'Cake\Error\ErrorTrap' => ['_defaultConfig'],
            'Cake\Error\ExceptionTrap' => ['_defaultConfig'],
            'Cake\Error\Middleware\ErrorHandlerMiddleware' => ['_defaultConfig'],
        ],
        'Event' => [
            'Cake\Event\Decorator\AbstractDecorator' => ['_callable', '_options'],
            'Cake\Event\Event' => ['_name', '_subject', '_data', '_stopped'],
            'Cake\Event\EventDispatcherTrait' => ['_eventManager', '_eventClass'],
            'Cake\Event\EventList' => ['_events'],
            'Cake\Event\EventManager' => [
                '_generalManager', '_listeners', '_isGlobal', '_eventList', '_trackEvents',
            ],
        ],
        'Form' => [
            'Cake\Form\Schema' => ['_fields', '_fieldDefaults'],
            'Cake\Form\Form' => ['_schemaClass', '_schema', '_errors', '_data'],
        ],
        'Http' => [
            'Cake\Http\CorsBuilder' => ['_response', '_origin', '_isSsl', '_headers'],
            'Cake\Http\Client' => ['_cookies', '_mockAdapter', '_adapter', '_defaultConfig'],
            'Cake\Http\FlashMessage' => ['_defaultConfig'],
            'Cake\Http\Middleware\CspMiddleware' => ['_defaultConfig'],
            'Cake\Http\Response\AbstractStreamResponse' => ['_defaultConfig'],
            'Cake\Http\Response\JsonStreamResponse' => ['_defaultConfig'],
            'Cake\Http\Client\Adapter\Stream' => [
                '_context', '_contextOptions', '_sslContextOptions', '_stream', '_connectionErrors',
            ],
            'Cake\Http\Client\FormData' => ['_boundary', '_hasFile', '_hasComplexPart', '_parts'],
            'Cake\Http\Client\Auth\Digest' => ['_client'],
            'Cake\Http\Client\Response' => ['_xml', '_json'],
            'Cake\Http\Middleware\CsrfProtectionMiddleware' => ['_config'],
            'Cake\Http\Middleware\SessionCsrfProtectionMiddleware' => ['_config'],
            'Cake\Http\Response' => [
                '_statusCodes', '_status', '_file', '_fileRange', '_charset', '_cacheDirectives',
                '_cookies', '_reasonPhrase', '_streamMode', '_streamTarget',
            ],
            'Cake\Http\ServerRequest' => ['_environment', '_detectors', '_detectorCache'],
            'Cake\Http\Session' => ['_engine', '_started', '_lifetime', '_isCLI'],
            'Cake\Http\Session\DatabaseSession' => ['_table', '_timeout'],
            'Cake\Http\Session\CacheSession' => ['_options'],
        ],
        'I18n' => [
            'Cake\I18n\MessagesFileLoader' => ['_name', '_plugin', '_locale', '_extension'],
            'Cake\I18n\ChainMessagesLoader' => ['_loaders'],
            'Cake\I18n\Date' => ['_toStringFormat', '_jsonEncodeFormat'],
            'Cake\I18n\DateTime' => ['_toStringFormat', '_jsonEncodeFormat'],
            'Cake\I18n\Time' => ['_toStringFormat', '_jsonEncodeFormat'],
            'Cake\I18n\I18n' => ['_collection', '_defaultLocale'],
            'Cake\I18n\Number' => ['_formatters', '_defaultCurrency', '_defaultCurrencyFormat'],
            'Cake\I18n\PluralRules' => ['_rulesMap'],
            'Cake\I18n\TranslatorRegistry' => ['_loaders', '_defaultFormatter', '_useFallback', '_cacher'],
            'Cake\I18n\PluralsRules' => ['_rulesMap'],
        ],
        'Lock' => [
            'Cake\Lock\Lock' => ['_dsnClassMap', '_registry'],
            'Cake\Lock\LockEngine' => ['_defaultConfig'],
            'Cake\Lock\Engine\FileLockEngine' => ['_defaultConfig', '_handles'],
            'Cake\Lock\Engine\MemcachedLockEngine' => ['_defaultConfig', '_memcached'],
            'Cake\Lock\Engine\RedisLockEngine' => ['_defaultConfig', '_redis'],
        ],
        'Log' => [
            'Cake\Log\Log' => ['_dirtyConfig', '_levels', '_levelMap', '_dsnClassMap', '_registry'],
            'Cake\Log\Engine\ArrayLog' => ['_defaultConfig'],
            'Cake\Log\Engine\BaseLog' => ['_defaultConfig'],
            'Cake\Log\Engine\ConsoleLog' => ['_output', '_defaultConfig'],
            'Cake\Log\Engine\SyslogLog' => ['_open', '_levelMap', '_defaultConfig'],
            'Cake\Log\Engine\FileLog' => ['_path', '_file', '_size', '_defaultConfig'],
            'Cake\Log\Formatter\AbstractFormatter' => ['_defaultConfig'],
            'Cake\Log\Formatter\DefaultFormatter' => ['_defaultConfig'],
            'Cake\Log\Formatter\JsonFormatter' => ['_defaultConfig'],
        ],
        'Mailer' => [
            'Cake\Mailer\AbstractTransport' => ['_defaultConfig'],
            'Cake\Mailer\Mailer' => ['_dsnClassMap'],
            'Cake\Mailer\Transport\SmtpTransport' => [
                '_socket', '_content', '_lastResponse', '_defaultConfig',
            ],
            'Cake\Mailer\TransportFactory' => ['_dsnClassMap', '_registry'],
        ],
        'Network' => [
            'Cake\Network\Socket' => [
                '_encryptMethods', '_connectionErrors', '_defaultConfig',
            ],
        ],
        'ORM' => [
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
        'Routing' => [
            'Cake\Routing\Router' => [
                '_defaultRouteClass', '_fullBaseUrl', '_collection', '_requestContext', '_namedExpressions',
                '_request', '_initialState', '_urlFilters', '_defaultExtensions', '_routePaths',
            ],
            'Cake\Routing\RouteCollection' => [
                '_routeTable', '_named', '_paths', '_middleware', '_middlewareGroups', '_extensions',
            ],
            'Cake\Routing\RouteBuilder' => [
                '_resourceMap', '_routeClass', '_extensions',
                '_path', '_params', '_namePrefix', '_collection',
            ],
            'Cake\Routing\Route\Route' => [
                '_greedy', '_compiledRoute', '_name', '_extensions',
            ],
            'Cake\Routing\Route\DashedRoute' => ['_inflectedDefaults'],
            'Cake\Routing\Route\InflectedRoute' => ['_inflectedDefaults'],
            'Cake\Routing\Exception\MissingRouteException' => ['_messageTemplateWithMethod'],
        ],
        'Utility' => [
            'Cake\Utility\Inflector' => [
                '_plural', '_singular', '_irregular', '_uninflected', '_cache', '_initialState',
            ],
            'Cake\Utility\Security' => ['_hashType', '_salt', '_instance'],
            'Cake\Utility\CookieCryptTrait' => ['_validCiphers'],
            'Cake\Utility\Text' => ['_defaultTransliterator', '_defaultTransliteratorId', '_defaultHtmlNoCount'],
        ],
        'Validation' => [
            'Cake\Validation\RulesProvider' => ['_class', '_reflection'],
            'Cake\Validation\Validator' => [
                '_fields', '_providers', '_defaultProviders', '_presenceMessages',
                '_useI18n', '_allowEmptyMessages', '_allowEmptyFlags', '_stopOnFailure',
            ],
            'Cake\Validation\ValidatorAwareTrait' => ['_validatorClass', '_validators'],
            'Cake\Validation\ValidationRule' => [
                '_rule', '_on', '_last', '_message', '_provider', '_pass',
            ],
            'Cake\Validation\ValidationSet' => [
                '_rules', '_validatePresent', '_allowEmpty',
            ],
            'Cake\Validation\Validation' => ['_pattern'],
        ],
        'View' => [
            'Cake\View\Cell' => ['_validCellOptions', '_cache'],
            'Cake\View\Helper' => ['_View', '_defaultConfig'],
            'Cake\View\HelperRegistry' => ['_View'],
            'Cake\View\StringTemplate' => ['_compactAttributes', '_configStack', '_compiled', '_defaultConfig'],
            'Cake\View\StringTemplateTrait' => ['_templater'],
            // Can't rename _helpers as it conflicts with View::$helpers (config array)
            'Cake\View\View' => [
                '_ext', '_passedVars', '_paths', '_pathsForPlugin',
                '_parents', '_current', '_currentType', '_stack', '_viewBlockClass',
                '_defaultConfig',
            ],
            'Cake\View\JsonView' => ['_defaultConfig'],
            'Cake\View\SerializedView' => ['_defaultConfig'],
            'Cake\View\XmlView' => ['_defaultConfig'],
            'Cake\View\ViewBlock' => ['_blocks', '_active', '_discardActiveBufferOnEnd'],
            'Cake\View\ViewBuilder' => [
                '_templatePath', '_template', '_plugin', '_theme', '_layout',
                '_autoLayout', '_layoutPath', '_name', '_className', '_options',
                '_configMergeStrategy', '_helpers', '_vars',
            ],
            'Cake\View\ViewVarsTrait' => ['_viewBuilder'],

            'Cake\View\Form\ArrayContext' => ['_context'],
            'Cake\View\Form\EntityContext' => [
                '_context', '_rootName', '_isCollection', '_tables', '_validator',
            ],
            'Cake\View\Form\FormContext' => ['_form', '_validator'],

            'Cake\View\Helper\FormHelper' => [
                '_defaultWidgets', '_locator', '_context', '_contextFactory', '_defaultConfig',
                '_lastAction', '_valueSources', '_groupedInputTypes',
            ],
            'Cake\View\Helper\BreadcrumbsHelper' => ['_defaultConfig'],
            'Cake\View\Helper\HtmlHelper' => ['_includedAssets', '_scriptBlockOptions', '_defaultConfig'],
            'Cake\View\Helper\IdGeneratorTrait' => ['_idPrefix', '_idSuffixes'],
            'Cake\View\Helper\PaginatorHelper' => ['_defaultConfig'],
            'Cake\View\Helper\TextHelper' => ['_placeholders'],
            'Cake\View\Helper\TimeHelper' => ['_defaultConfig'],
            'Cake\View\Helper\UrlHelper' => ['_assetUrlClassName', '_defaultConfig'],

            'Cake\View\Widget\BasicWidget' => ['_templates'],
            'Cake\View\Widget\ButtonWidget' => ['_templates'],
            'Cake\View\Widget\DateTimeWidget' => ['_templates'],
            'Cake\View\Widget\LabelWidget' => ['_templates', '_labelTemplate'],
            'Cake\View\Widget\MultiCheckboxWidget' => ['_label'],
            'Cake\View\Widget\NestingLabelWidget' => ['_labelTemplate'],
            'Cake\View\Widget\RadioWidget' => ['_label'],
            'Cake\View\Widget\WidgetLocator' => ['_widgets', '_templates', '_view'],
            'Cake\View\Widget\YearWidget' => ['_select'],
        ],
        'TestSuite' => [
            'Cake\TestSuite\Constraint\EventFired' => ['_eventManager'],
            'Cake\TestSuite\Constraint\EventFiredWith' => ['_eventManager', '_dataKey', '_dataValue'],
            'Cake\TestSuite\Fixture\TestFixture' => ['_schema'],
            'Cake\TestSuite\IntegrationTestTrait' => [
                '_request', '_response', '_exception', '_session', '_cookie',
                '_controller', '_viewName', '_layoutName', '_requestSession',
                '_securityToken', '_csrfToken', '_retainFlashMessages', '_flashMessages',
                '_cookieEncryptionKey', '_unlockedFields', '_csrfKeyName',
            ],
            'Cake\TestSuite\StringCompareTrait' => ['_compareBasePath', '_updateComparisons'],
            'Cake\TestSuite\TestCase' => ['_configure', '_capturedError'],
        ],
    ];

    foreach ($map as $definitions) {
        foreach ($definitions as $className => $methods) {
            foreach ($methods as $method) {
                $rectorConfig->ruleWithConfiguration(RenamePropertyRector::class, [
                    new RenameProperty($className, $method, substr($method, 1)),
                ]);
            }
        }
    }

    $rectorConfig->rule(DsnClassMapRector::class);

    // ===== Add static return types =====

    $staticReturnTypeMap = [
        'Cake\Console\BaseCommand' => ['setName'],
        'Cake\Controller\Controller' => [
            'setName', 'setPlugin', 'enableAutoRender', 'disableAutoRender', 'addViewClasses',
        ],
        'Cake\Core\BasePlugin' => ['enable', 'disable'],
        'Cake\Core\PluginApplicationInterface' => ['addPlugin'],
        'Cake\Core\PluginInterface' => ['enable', 'disable'],
        'Cake\Database\TypedResultInterface' => ['setReturnType'],
        'Cake\Datasource\EntityInterface' => [
            'setHidden', 'setVirtual', 'setDirty', 'setErrors', 'setError', 'setAccess',
            'setPatchable', 'setSource', 'set', 'unset', 'setNew',
        ],
        'Cake\Datasource\InvalidPropertyInterface' => ['setInvalid', 'setInvalidField'],
        'Cake\Datasource\RepositoryInterface' => ['setAlias', 'setRegistryAlias'],
        'Cake\Event\EventInterface' => ['setResult', 'setData'],
        'Cake\Form\Form' => ['setSchema', 'setErrors', 'set', 'setData'],
        'Cake\Http\BaseApplication' => ['addPlugin', 'addOptionalPlugin'],
        'Cake\Mailer\Mailer' => ['setRenderer', 'setViewVars', 'render', 'setProfile', 'restore', 'reset'],
        'Cake\ORM\Behavior\Translate\TranslateStrategyInterface' => ['setLocale'],
        'Cake\ORM\Locator\LocatorInterface' => ['setConfig'],
        'Cake\ORM\Table' => [
            'setTable', 'setAlias', 'setRegistryAlias', 'setConnection', 'setSchema',
            'setPrimaryKey', 'setDisplayField', 'setEntityClass', 'addBehavior',
            'addBehaviors', 'removeBehavior', 'addAssociations',
        ],
        'Cake\View\View' => [
            'setRequest', 'setResponse', 'setTemplatePath',
            'enableAutoLayout', 'disableAutoLayout', 'setTheme', 'setTemplate',
            'set', 'start', 'append', 'assign', 'reset', 'end', 'extend',
            'loadHelpers', 'setPlugin', 'setElementCache',
        ],
    ];

    // For cakephp/cakephp#18115
    foreach ($staticReturnTypeMap as $className => $methods) {
        foreach ($methods as $method) {
            $rectorConfig->ruleWithConfiguration(AddReturnTypeDeclarationRector::class, [
                new AddReturnTypeDeclaration($className, $method, new SimpleStaticType($className)),
            ]);
        }
    }

    $rectorConfig->rule(WidenTableConditionsRector::class);

    // ===== Change parameter types to interfaces =====

    // Command event hooks still receive arguments and IO.
    $rectorConfig->ruleWithConfiguration(AddParamTypeDeclarationRector::class, [
        new AddParamTypeDeclaration(
            'Cake\Console\BaseCommand',
            'beforeExecute',
            2,
            new ObjectType('Cake\Console\ConsoleIoInterface'),
        ),
        new AddParamTypeDeclaration(
            'Cake\Console\BaseCommand',
            'afterExecute',
            2,
            new ObjectType('Cake\Console\ConsoleIoInterface'),
        ),
    ]);

    // ===== Remove underscores from method names =====

    $map = [
        'Cache' => [
            'Cake\Cache\Cache' => ['_buildEngine'],
            'Cake\Cache\CacheEngine' => ['_key'],
            'Cake\Cache\Engine\FileEngine' => ['_clearDirectory', '_setKey', '_active', '_key'],
            'Cake\Cache\Engine\MemcachedEngine' => ['_setOptions'],
            'Cake\Cache\Engine\RedisEngine' => [
                '_connect', '_connectTransient', '_connectPersistent', '_createRedisInstance',
            ],
        ],
        'Collection' => [
            'Cake\Collection\ExtractTrait' => [
                '_propertyExtractor', '_simpleExtract', '_createMatcherFilter',
            ],
            'Cake\Collection\Iterator\MapReduce' => ['_execute'],
            'Cake\Collection\Iterator\TreePrinter' => ['_fetchCurrent'],
        ],
        'Command' => [
            // Pre 5.4 location, kept for apps upgrading straight from 5.3 or older
            'Cake\Command\Helper\TreeHelper' => [
                '_calculateWidths', '_cellWidth', '_rowSeparator', '_render', '_addStyle',
            ],
            'Cake\Command\Helper\TableHelper' => [
                '_calculateWidths', '_cellWidth', '_rowSeparator', '_render', '_addStyle',
            ],
            'Cake\Command\RoutesGenerateCommand' => ['_splitArgs'],
            'Cake\Command\I18nExtractCommand' => [
                '_getPaths', '_addTranslation', '_extract', '_extractTokens', '_parse',
                '_buildFiles', '_store', '_writeFiles', '_writeHeader', '_getStrings',
                '_formatString', '_markerError', '_searchFiles', '_isExtractingApp', '_isPathUsable',
            ],
            'Cake\Command\PluginAssetsTrait' => [
                '_list', '_process', '_remove', '_createDirectory',
                '_createSymlink', '_makeRelativePath', '_copyDirectory',
                '_isSymlinkValid',
            ],
        ],
        'Console' => [
            'Cake\Console\Helper\TreeHelper' => [
                '_calculateWidths', '_cellWidth', '_rowSeparator', '_render', '_addStyle',
            ],
            'Cake\Console\Helper\TableHelper' => [
                '_calculateWidths', '_cellWidth', '_rowSeparator', '_render', '_addStyle',
            ],
            'Cake\Console\HelpFormatter' => ['_generateUsage', '_getMaxLength'],
            'Cake\Console\ConsoleIo' => ['_getInput'],
            'Cake\Console\ConsoleOutput' => ['_replaceTags'],
            'Cake\Console\ConsoleOptionParser' => [
                '_parseLongOption', '_parseShortOption', '_parseOption', '_optionExists', '_parseArg', '_nextToken',
            ],
        ],
        'Controller' => [
            'Cake\Controller\Component\FormProtectionComponent' => ['_getSessionId'],
            'Cake\Controller\Controller' => ['_templatePath'],
        ],
        'Core' => [
            'Cake\Core\App' => ['_classExistsInBase'],
            'Cake\Core\Configure' => ['_getEngine'],
            'Cake\Core\Configure\Engine\IniConfig' => ['_parseNestedValues', '_value'],
            'Cake\Core\ObjectRegistry' => [
                '_checkDuplicate', '_resolveClassName', '_throwMissingClassError', '_create',
            ],
            'Cake\Core\ConventionsTrait' => [
                '_fixtureName', '_entityName', '_modelKey', '_modelNameFromKey',
                '_singularName', '_variableName', '_singularHumanName', '_camelize',
                '_pluralHumanName', '_pluginPath', '_pluginNamespace',
            ],
            'Cake\Core\Configure\FileConfigTrait' => ['_getFilePath'],
            'Cake\Core\InstanceConfigTrait' => ['_configRead', '_configWrite', '_configDelete'],
        ],
        'Database' => [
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

        'Datasource' => [
            'Cake\Datasource\QueryCacher' => ['_resolveKey', '_resolveCacher'],
            'Cake\Datasource\EntityTrait' => [
                '_accessor', '_nestedErrors', '_readHasErrors', '_readError',
            ],
            'Cake\Datasource\ModelAwareTrait' => ['_setModelClass'],
            'Cake\Datasource\Paging\NumericPaginator' => ['_removeAliases', '_prefix'],
            'Cake\Datasource\RulesChecker' => ['_checkRules', '_addError'],
        ],

        'Error' => [
            'Cake\Error\Renderer\WebExceptionRenderer' => [
                '_getController', '_customMethod', '_method',
                '_message', '_template', '_outputMessage',
                '_outputMessageSafe', '_shutdown',
            ],
            'Cake\Error\Debugger' => ['_highlight'],
        ],

        'Event' => [
            'Cake\Event\Decorator\AbstractDecorator' => ['_call'],
            'Cake\Event\Decorator\ConditionDecorator' => ['_evaluateCondition'],
            'Cake\Event\EventManager' => [
                '_attachSubscriber', '_detachSubscriber', '_callListener',
            ],
        ],

        'Form' => [
            'Cake\Form\Form' => ['_buildSchema'],
            'Cake\Form\Schema' => ['_addField'],
        ],

        'Http' => [
            'Cake\Http\CorsBuilder' => ['_normalizeDomains'],
            'Cake\Http\Session' => ['_defaultConfig', '_overwrite', '_hasSession', '_timedOut'],
            'Cake\Http\Client' => [
                '_doRequest', '_mergeOptions', '_createRequest', '_typeHeaders',
                '_addAuthentication', '_addProxy', '_createAuth',
            ],

            'Cake\Http\ServerRequest' => [
                '_setConfig', '_acceptHeaderDetector', '_headerDetector',
                '_paramDetector', '_environmentDetector',
            ],

            'Cake\Http\Response' => [
                '_createStream', '_setContentType', '_setHeader', '_clearHeader',
                '_setStatus', '_setCacheControl', '_getUTCDate', '_fileRange',
            ],

            'Cake\Http\Cookie\Cookie' => ['_setValue', '_flatten', '_expand'],

            // Can't rename _getHeaders as it conflicts with the MessageTrait::getHeaders() method
            // Can't rename _getBody as it conflicts with the MessageTrait::getBody() method
            // Can't rename _getCookies as it conflicts with the Response::getCookies() method
            // Can't rename _getJson as it conflicts with the Response::getJson() method
            // Can't rename _getXml as it conflicts with the Response::getXml() method
            'Cake\Http\Client\Response' => [
                '_decodeGzipBody', '_parseHeaders',
            ],

            'Cake\Http\Client\FormDataPart' => ['_headerParameterToString'],
            'Cake\Http\Client\Auth\Basic' => ['_generateHeader'],
            'Cake\Http\Client\Auth\Digest' => ['_generateHeader', '_getServerInfo'],
            'Cake\Http\Client\Auth\Oauth' => [
                '_plaintext', '_hmacSha1', '_rsaSha1', '_normalizedUrl',
                '_normalizedParams', '_normalizeData', '_buildAuth',
                '_encode',
            ],

            'Cake\Http\Client\Adapter\Stream' => [
                '_buildContext', '_buildHeaders', '_buildContent', '_buildOptions',
                '_buildSslContext', '_buildResponse', '_open',
            ],

            'Cake\Http\Middleware\CsrfProtectionMiddleware' => [
                '_unsetTokenField', '_verifyToken', '_addTokenCookie',
                '_validateToken', '_createCookie',
            ],
        ],

        'I18n' => [
            'Cake\I18n\DateFormatTrait' => ['_formatObject'],
            'Cake\I18n\Number' => ['_setAttributes'],
            'Cake\I18n\RelativeTimeFormatter' => ['_options', '_diffData'],
            'Cake\I18n\TranslatorRegistry' => ['_getTranslator'],
            'Cake\I18n\Parser\MoFileParser' => ['_readLong'],
            'Cake\I18n\Parser\PoFileParser' => ['_addMessage'],
        ],

        'Lock' => [
            'Cake\Lock\Lock' => ['_buildEngine'],
            'Cake\Lock\Engine\MemcachedLockEngine' => ['_connect'],
            'Cake\Lock\Engine\RedisLockEngine' => ['_connect'],
        ],

        'Log' => [
            'Cake\Log\Engine\FileLog' => ['_getFilename', '_rotateFile'],
            'Cake\Log\Engine\SyslogLog' => ['_open', '_write'],
        ],

        'Mailer' => [
            'Cake\Mailer\TransportFactory' => ['_buildTransport'],
            'Cake\Mailer\Transport\MailTransport' => ['_mail'],
            'Cake\Mailer\Transport\SmtpTransport' => [
                '_bufferResponseLines', '_parseAuthType',
                '_auth', '_authPlain', '_authLogin', '_authXoauth2',
                '_prepareFromCmd', '_prepareRcptCmd', '_prepareFromAddress',
                '_prepareRecipientAddresses', '_prepareMessage',
                '_sendRcpt', '_sendData', '_generateSocket', '_smtpSend',
            ],
        ],

        'Network' => [
            'Cake\Network\Socket' => ['_getStreamSocketClient', '_setSslContext', '_connectionErrorHandler'],
        ],

        'ORM' => [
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

        'Routing' => [
            'Cake\Routing\Router' => ['_methodRoute', '_makeRoute', '_applyUrlFilters'],
            'Cake\Routing\RouteBuilder' => ['_methodRoute', '_makeRoute'],
            'Cake\Routing\RouteCollection' => ['_getNames'],
            'Cake\Routing\Route\Route' => [
                '_writeRoute', '_parseExtension', '_parseArgs',
                '_persistParams', '_matchMethod', '_writeUrl',
            ],
            'Cake\Routing\Route\DashedRoute' => ['_camelizePlugin' ,'_dasherize'],
            'Cake\Routing\Route\EntityRoute' => ['_checkEntity'],
            'Cake\Routing\Route\InflectedRoute' => ['_underscore'],
            'Cake\Routing\Middleware\AssetMiddleware' => ['_getAssetFile'],
        ],

        'TestSuite' => [
            'Cake\TestSuite\IntegrationTestTrait' => [
                '_sendRequest', '_makeDispatcher', '_handleError',
                '_buildRequest', '_addTokens', '_castToString',
                '_url', '_getBodyAsString',
            ],
            'Cake\TestSuite\MiddlewareDispatcher' => ['_createRequest'],
            'Cake\TestSuite\TestCase' => ['_assertAttributes', '_normalizePath', '_getTableClassName'],
            'Cake\TestSuite\Fixture\TestFixture' => [
                '_tableFromClass', '_schemaFromReflection', '_getRecords', '_aliasFromClass',
            ],
            'Cake\TestSuite\Constraint\Response\ResponseBase' => ['_getBodyAsString'],
            'Cake\TestSuite\LogTestTrait' => ['_expectLogMessage'],
        ],

        'Utility' => [
            'Cake\Utility\CookieCryptTrait' => [
                '_getCookieEncryptionKey', '_encrypt', '_checkCipher',
                '_decrypt', '_decode', '_implode', '_explode',
            ],
            'Cake\Utility\Hash' => [
                '_splitConditions', '_matchToken', '_matches', '_simpleOp', '_squash',
            ],
            'Cake\Utility\Text' => ['_strlen', '_substr', '_removeLastWord'],
            'Cake\Utility\Xml' => ['_loadXml', '_createChild'],
            'Cake\Utility\MergeVariablesTrait' => ['_mergeVars', '_mergeProperty', '_mergePropertyData'],
            'Cake\Utility\Inflector' => ['_cache'],
            'Cake\Utility\Security' => ['_checkKey'],
        ],

        'Validation' => [
            'Cake\Validation\ValidationRule' => ['_skip', '_addValidatorProps'],
            'Cake\Validation\Validation' => ['_check', '_getDateString', '_populateIp', '_reset'],
            'Cake\Validation\Validator' => [
                '_convertValidatorToArray', '_checkPresence', '_canBeEmpty', '_processRules',
            ],
        ],

        'View' => [
            'Cake\View\View' => [
                '_evaluate', '_getTemplateFileName', '_inflectTemplateFileName',
                '_checkFilePath', '_getLayoutFileName', '_getElementFileName', '_getSubPaths',
                '_paths', '_elementCache', '_renderElement',
            ],
            'Cake\View\Cell' => ['_cacheConfig'],
            'Cake\View\CellTrait' => ['_createCell'],
            'Cake\View\ViewBuilder' => ['_checkViewVars'],
            'Cake\View\JsonView' => ['_dataToSerialize'],
            'Cake\View\SerializedView' => ['_serialize'],
            'Cake\View\StringTemplate' => ['_compileTemplates', '_formatAttribute'],

            // Helpers
            'Cake\View\Helper' => ['_confirm'],
            'Cake\View\Helper\FormHelper' => [
                '_formUrl', '_lastAction', '_csrfField', '_getFormProtectorSessionId',
                '_groupTemplate', '_inputContainerTemplate', '_getInput', '_parseOptions',
                '_inputType', '_optionsOptions', '_magicOptions', '_getLabel', '_fieldName',
                '_extractOption', '_inputLabel', '_initInputField', '_isDisabled', '_getContext',
            ],
            'Cake\View\Helper\HtmlHelper' => ['_renderCells', '_nestedListItem'],
            'Cake\View\Helper\PaginatorHelper' => [
                '_toggledLink', '_removeAlias', '_getNumbersStartAndEnd', '_formatNumber',
                '_modulusNumbers', '_firstNumber', '_lastNumber',
            ],
            'Cake\View\Helper\TextHelper' => [
                '_insertPlaceHolder', '_linkUrls', '_prepareLinkLabel', '_linkEmails',
            ],
            'Cake\View\Helper\TimeHelper' => ['_getTimezone'],
            'Cake\View\Helper\IdGeneratorTrait' => ['_clearIds', '_id', '_idSuffix', '_domId'],

            // Form Context
            'Cake\View\Form\EntityContext' => [
                '_prepare', '_schemaDefault', '_extractMultiple',
                '_getProp', '_getValidator', '_getTable',
            ],
            'Cake\View\Form\FormContext' => ['_schemaDefault'],

            // Widgets
            'Cake\View\Widget\SelectBoxWidget' => [
                '_renderContent', '_emptyValue', '_renderOptgroup',
                '_renderOptions', '_isSelected', '_isDisabled',
            ],
            'Cake\View\Widget\MultiCheckboxWidget' => ['_renderInputs', '_renderInput', '_isSelected', '_isDisabled'],
            'Cake\View\Widget\RadioWidget' => ['_renderInput', '_renderLabel', '_isDisabled'],
            'Cake\View\Widget\CheckboxWidget' => ['_isChecked'],
            'Cake\View\Widget\WidgetLocator' => ['_resolveWidget'],
        ],
    ];

    foreach ($map as $definitions) {
        foreach ($definitions as $className => $methods) {
            foreach ($methods as $method) {
                $rectorConfig->ruleWithConfiguration(RenameMethodRector::class, [
                    new MethodCallRename($className, $method, substr($method, 1)),
                ]);
            }
        }
    }

    // Rename methods that start with an underscore to a new, non-conflicting name.

    $map = [
        'Collection' => [
            'Cake\Collection\ExtractTrait' => [
                '_extract' => 'extractColumn',
            ],
        ],
        'Console' => [
            'Cake\Console\ConsoleOutput' => [
                '_write' => 'writeStream',
            ],
        ],
        'Form' => [
            'Cake\Form\Form' => [
                '_execute' => 'process',
            ],
        ],
        'Http' => [
            'Cake\Http\Client' => [
                '_sendRequest' => 'processRequest',
            ],
            'Cake\Http\ServerRequest' => [
                '_is' => 'isType',
            ],
            'Cake\Http\Client\Adapter\Stream' => [
                '_send' => 'processRequest',
            ],
        ],
        'I18n' => [
            'Cake\I18n\DateFormatTrait' => [
                '_parseDateTime' => 'processDateTime',
            ],
        ],
        'Mailer' => [
            'Cake\Mailer\Transport\SmtpTransport' => [
                '_connect' => 'connectSmtp',
                '_disconnect' => 'disconnectSmtp',
            ],
        ],
        'ORM' => [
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
        'Utility' => [
            'Cake\Utility\Hash' => [
                '_filter' => 'doFilter',
                '_merge' => 'doMerge',
            ],
            'Cake\Utility\Text' => [
                '_wordWrap' => 'doWordWrap',
            ],
            'Cake\Utility\Xml' => [
                '_fromArray' => 'doFromArray',
                '_toArray' => 'doToArray',
            ],
        ],
        'View' => [
            'Cake\View\View' => [
                '_render' => 'renderFile',
            ],
            'Cake\View\Helper\PaginatorHelper' => [
                '_numbers' => 'buildNumbers',
            ],
        ],
    ];

    foreach ($map as $definitions) {
        foreach ($definitions as $className => $methods) {
            foreach ($methods as $oldMethod => $newMethod) {
                $rectorConfig->ruleWithConfiguration(RenameMethodRector::class, [
                    new MethodCallRename($className, $oldMethod, $newMethod),
                ]);
            }
        }
    }

    $rectorConfig->rule(ConsoleArgumentRector::class);

    // Rename validChoice() to validateChoice() for console input classes
    // @see https://github.com/cakephp/cakephp/pull/19220
    $rectorConfig->ruleWithConfiguration(RenameMethodRector::class, [
        new MethodCallRename('Cake\Console\ConsoleInputArgument', 'validChoice', 'validateChoice'),
        new MethodCallRename('Cake\Console\ConsoleInputOption', 'validChoice', 'validateChoice'),
    ]);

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

    $rectorConfig->rule(RemoveLegacyEscapeTitleRector::class);

    // BreadcrumbsHelper 'title' key/parameter renamed to 'content'
    // @see https://github.com/cakephp/cakephp/pull/18334
    $rectorConfig->rule(BreadcrumbsHelperTitleToContentRector::class);

    $rectorConfig->rule(RenameHelperTemplatesRector::class);

    // Binary column type changes for TYPE_VARBINARY support
    // 'binary' with 'fixed' => true becomes 'binary' (remove fixed)
    // 'binary' without 'fixed' becomes 'varbinary'
    // @see https://github.com/cakephp/cakephp/pull/19258
    $rectorConfig->rule(BinaryColumnToVarbinaryRector::class);

    $rectorConfig->rule(RestoreTextInsertDelimitersRector::class);

    // ===== callable to Closure type changes =====
    // These methods now use Closure instead of callable for more precise typing
    // @see https://github.com/cakephp/cakephp/pull/19368
    $rectorConfig->ruleWithConfiguration(AddParamTypeDeclarationRector::class, [
        // CsrfProtectionMiddleware::skipCheckCallback()
        new AddParamTypeDeclaration(
            'Cake\Http\Middleware\CsrfProtectionMiddleware',
            'skipCheckCallback',
            0,
            new ObjectType('Closure'),
        ),
        // SessionCsrfProtectionMiddleware::skipCheckCallback()
        new AddParamTypeDeclaration(
            'Cake\Http\Middleware\SessionCsrfProtectionMiddleware',
            'skipCheckCallback',
            0,
            new ObjectType('Closure'),
        ),
        // View::cache()
        new AddParamTypeDeclaration(
            'Cake\View\View',
            'cache',
            0,
            new ObjectType('Closure'),
        ),
        // TestCase::withErrorReporting()
        new AddParamTypeDeclaration(
            'Cake\TestSuite\TestCase',
            'withErrorReporting',
            1,
            new ObjectType('Closure'),
        ),
        // Table::executeTransaction()
        new AddParamTypeDeclaration(
            'Cake\ORM\Table',
            'executeTransaction',
            0,
            new ObjectType('Closure'),
        ),
        // AttributeCollection::filter()
        new AddParamTypeDeclaration(
            'Cake\AttributeResolver\AttributeCollection',
            'filter',
            0,
            new ObjectType('Closure'),
        ),
    ]);

    $rectorConfig->rule(ViewTableCellsRector::class);

    // ResultSetFactory::getDtoHydrator() return type
    $rectorConfig->ruleWithConfiguration(AddReturnTypeDeclarationRector::class, [
        new AddReturnTypeDeclaration(
            'Cake\ORM\ResultSetFactory',
            'getDtoHydrator',
            new ObjectType('Closure'),
        ),
    ]);
};
