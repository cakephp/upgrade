<?php
declare(strict_types=1);

return [
    'properties' => [
        'Cake\Lock\Lock' => ['_dsnClassMap', '_registry'],
        'Cake\Lock\LockEngine' => ['_defaultConfig'],
        'Cake\Lock\Engine\FileLockEngine' => ['_defaultConfig', '_handles'],
        'Cake\Lock\Engine\MemcachedLockEngine' => ['_defaultConfig', '_memcached'],
        'Cake\Lock\Engine\RedisLockEngine' => ['_defaultConfig', '_redis'],
    ],
    'methods' => [
        'Cake\Lock\Lock' => ['_buildEngine'],
        'Cake\Lock\Engine\MemcachedLockEngine' => ['_connect'],
        'Cake\Lock\Engine\RedisLockEngine' => ['_connect'],
    ],
];
