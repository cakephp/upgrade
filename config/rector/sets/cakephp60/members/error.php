<?php
declare(strict_types=1);

return [
    'properties' => [
        'Cake\Error\Debugger' => ['_defaultConfig', '_data'],
        'Cake\Error\ErrorLogger' => ['_defaultConfig'],
        'Cake\Error\ErrorTrap' => ['_defaultConfig'],
        'Cake\Error\ExceptionTrap' => ['_defaultConfig'],
        'Cake\Error\Middleware\ErrorHandlerMiddleware' => ['_defaultConfig'],
    ],
    'methods' => [
        'Cake\Error\Renderer\WebExceptionRenderer' => [
            '_getController', '_customMethod', '_method',
            '_message', '_template', '_outputMessage',
            '_outputMessageSafe', '_shutdown',
        ],
        'Cake\Error\Debugger' => ['_highlight'],
    ],
];
