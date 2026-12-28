<?php
declare(strict_types=1);

return [
    'properties' => [
        'Cake\Form\Schema' => ['_fields', '_fieldDefaults'],
        'Cake\Form\Form' => ['_schemaClass', '_schema', '_errors', '_data'],
    ],
    'methods' => [
        'Cake\Form\Form' => ['_buildSchema'],
        'Cake\Form\Schema' => ['_addField'],
    ],
    'renames' => [
        'Cake\Form\Form' => [
            '_execute' => 'process',
        ],
    ],
];
