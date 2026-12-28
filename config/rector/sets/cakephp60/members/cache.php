<?php
declare(strict_types=1);

return [
    'properties' => [
        'Cake\Cache\Cache' => ['_enabled', '_groups', '_registry', '_dsnClassMap'],
        'Cake\Cache\CacheEngine' => ['_groupPrefix', '_defaultConfig'],
        'Cake\Cache\Engine\ApcuEngine' => ['_compiledGroupNames'],
        'Cake\Cache\Engine\FileEngine' => ['_File', '_init', '_defaultConfig'],
        'Cake\Cache\Engine\MemcachedEngine' => [
            '_Memcached', '_serializers', '_compiledGroupNames', '_defaultConfig',
        ],
        'Cake\Cache\Engine\RedisEngine' => ['_Redis', '_defaultConfig'],
    ],
    'methods' => [
        'Cake\Cache\Cache' => ['_buildEngine'],
        'Cake\Cache\CacheEngine' => ['_key'],
        'Cake\Cache\Engine\FileEngine' => ['_clearDirectory', '_setKey', '_active', '_key'],
        'Cake\Cache\Engine\MemcachedEngine' => ['_setOptions'],
        'Cake\Cache\Engine\RedisEngine' => [
            '_connect', '_connectTransient', '_connectPersistent', '_createRedisInstance',
        ],
    ],
];
