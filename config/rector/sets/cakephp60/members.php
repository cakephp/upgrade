<?php
declare(strict_types=1);

use Cake\Upgrade\Rector\Cake6\DsnClassMapRector;
use Cake\Upgrade\Rector\Cake6\WidenTableConditionsRector;
use PHPStan\Type\ObjectType;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\MethodCall\RenameMethodRector;
use Rector\Renaming\Rector\PropertyFetch\RenamePropertyRector;
use Rector\Renaming\ValueObject\MethodCallRename;
use Rector\Renaming\ValueObject\RenameProperty;
use Rector\StaticTypeMapper\ValueObject\Type\SimpleStaticType;
use Rector\TypeDeclaration\Rector\ClassMethod\AddParamTypeDeclarationRector;
use Rector\TypeDeclaration\Rector\ClassMethod\AddReturnTypeDeclarationRector;
use Rector\TypeDeclaration\ValueObject\AddParamTypeDeclaration;
use Rector\TypeDeclaration\ValueObject\AddReturnTypeDeclaration;

return static function (RectorConfig $rectorConfig): void {
    $packages = [
        'Cache' => require __DIR__ . '/members/cache.php',
        'Collection' => require __DIR__ . '/members/collection.php',
        'Command' => require __DIR__ . '/members/command.php',
        'Console' => require __DIR__ . '/members/console.php',
        'Controller' => require __DIR__ . '/members/controller.php',
        'Core' => require __DIR__ . '/members/core.php',
        'Database' => require __DIR__ . '/members/database.php',
        'Datasource' => require __DIR__ . '/members/datasource.php',
        'Error' => require __DIR__ . '/members/error.php',
        'Event' => require __DIR__ . '/members/event.php',
        'Form' => require __DIR__ . '/members/form.php',
        'Http' => require __DIR__ . '/members/http.php',
        'I18n' => require __DIR__ . '/members/i18n.php',
        'Lock' => require __DIR__ . '/members/lock.php',
        'Log' => require __DIR__ . '/members/log.php',
        'Mailer' => require __DIR__ . '/members/mailer.php',
        'Network' => require __DIR__ . '/members/network.php',
        'ORM' => require __DIR__ . '/members/orm.php',
        'Routing' => require __DIR__ . '/members/routing.php',
        'Utility' => require __DIR__ . '/members/utility.php',
        'Validation' => require __DIR__ . '/members/validation.php',
        'View' => require __DIR__ . '/members/view.php',
        'TestSuite' => require __DIR__ . '/members/testsuite.php',
    ];

    foreach ($packages as $package) {
        foreach ($package['properties'] as $className => $properties) {
            foreach ($properties as $property) {
                $rectorConfig->ruleWithConfiguration(RenamePropertyRector::class, [
                    new RenameProperty($className, $property, substr($property, 1)),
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

    // Method mappings have historically been registered in alphabetical package order.
    ksort($packages);

    foreach (array_column($packages, 'methods') as $definitions) {
        foreach ($definitions as $className => $methods) {
            foreach ($methods as $method) {
                $rectorConfig->ruleWithConfiguration(RenameMethodRector::class, [
                    new MethodCallRename($className, $method, substr($method, 1)),
                ]);
            }
        }
    }

    foreach (array_column($packages, 'renames') as $definitions) {
        foreach ($definitions as $className => $methods) {
            foreach ($methods as $oldMethod => $newMethod) {
                $rectorConfig->ruleWithConfiguration(RenameMethodRector::class, [
                    new MethodCallRename($className, $oldMethod, $newMethod),
                ]);
            }
        }
    }
};
