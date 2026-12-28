<?php
declare(strict_types=1);

return [
    'properties' => [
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
    'methods' => [
        'Cake\Validation\ValidationRule' => ['_skip', '_addValidatorProps'],
        'Cake\Validation\Validation' => ['_check', '_getDateString', '_populateIp', '_reset'],
        'Cake\Validation\Validator' => [
            '_convertValidatorToArray', '_checkPresence', '_canBeEmpty', '_processRules',
        ],
    ],
];
