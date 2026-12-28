<?php
declare(strict_types=1);

return [
    'properties' => [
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
    'methods' => [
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
];
