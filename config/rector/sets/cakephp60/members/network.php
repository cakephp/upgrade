<?php
declare(strict_types=1);

return [
    'properties' => [
        'Cake\Network\Socket' => [
            '_encryptMethods', '_connectionErrors', '_defaultConfig',
        ],
    ],
    'methods' => [
        'Cake\Network\Socket' => ['_getStreamSocketClient', '_setSslContext', '_connectionErrorHandler'],
    ],
];
