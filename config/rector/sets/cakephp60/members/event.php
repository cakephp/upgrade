<?php
declare(strict_types=1);

return [
    'properties' => [
        'Cake\Event\Decorator\AbstractDecorator' => ['_callable', '_options'],
        'Cake\Event\Event' => ['_name', '_subject', '_data', '_stopped'],
        'Cake\Event\EventDispatcherTrait' => ['_eventManager', '_eventClass'],
        'Cake\Event\EventList' => ['_events'],
        'Cake\Event\EventManager' => [
            '_generalManager', '_listeners', '_isGlobal', '_eventList', '_trackEvents',
        ],
    ],
    'methods' => [
        'Cake\Event\Decorator\AbstractDecorator' => ['_call'],
        'Cake\Event\Decorator\ConditionDecorator' => ['_evaluateCondition'],
        'Cake\Event\EventManager' => [
            '_attachSubscriber', '_detachSubscriber', '_callListener',
        ],
    ],
];
