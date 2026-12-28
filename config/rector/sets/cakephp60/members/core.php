<?php
declare(strict_types=1);

return [
    'properties' => [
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
    'methods' => [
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
];
