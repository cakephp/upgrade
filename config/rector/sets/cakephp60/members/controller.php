<?php
declare(strict_types=1);

return [
    'properties' => [
        'Cake\Controller\Component\FlashComponent' => ['_defaultConfig'],
        'Cake\Controller\Component\FormProtectionComponent' => ['_defaultConfig'],
        'Cake\Controller\ComponentRegistry' => ['_Controller'],
        'Cake\Controller\Controller' => ['_components'],
        'Cake\Controller\Component' => ['_registry', '_defaultConfig'],
    ],
    'methods' => [
        'Cake\Controller\Component\FormProtectionComponent' => ['_getSessionId'],
        'Cake\Controller\Controller' => ['_templatePath'],
    ],
];
