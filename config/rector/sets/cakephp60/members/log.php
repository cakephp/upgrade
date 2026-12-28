<?php
declare(strict_types=1);

return [
    'properties' => [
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
    'methods' => [
        'Cake\Log\Engine\FileLog' => ['_getFilename', '_rotateFile'],
        'Cake\Log\Engine\SyslogLog' => ['_open', '_write'],
    ],
];
