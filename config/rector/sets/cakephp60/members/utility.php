<?php
declare(strict_types=1);

return [
    'properties' => [
        'Cake\Utility\Inflector' => [
            '_plural', '_singular', '_irregular', '_uninflected', '_cache', '_initialState',
        ],
        'Cake\Utility\Security' => ['_hashType', '_salt', '_instance'],
        'Cake\Utility\CookieCryptTrait' => ['_validCiphers'],
        'Cake\Utility\Text' => ['_defaultTransliterator', '_defaultTransliteratorId', '_defaultHtmlNoCount'],
    ],
    'methods' => [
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
    'renames' => [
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
];
