<?php

use Cake\Validation\Validator;

function configure(Validator $validator): void
{
    $validator->requirePresence(field: [
        'email' => ['mode' => 'create', 'message' => 'update'],
        'name' => ['when' => Validator::WHEN_UPDATE, 'mode' => 'create'],
        'nickname' => ['mode' => false],
        'create',
    ], mode: 'update');
    $validator->add(rule: ['on' => Validator::WHEN_CREATE, 'message' => 'create'], name: 'email', field: 'email');
    $validator->add('state', [
        'inList' => ['on' => 'update', 'rule' => ['inList', ['create', 'update']]],
        'notBlank' => ['on' => static fn(array $context): bool => $context['newRecord']],
    ]);
}

-----
<?php

use Cake\Validation\Enum\When;
use Cake\Validation\Validator;

function configure(Validator $validator): void
{
    $validator->requirePresence(field: [
        'email' => ['mode' => When::Create, 'message' => 'update'],
        'name' => ['when' => When::Update, 'mode' => When::Create],
        'nickname' => ['mode' => false],
        'create',
    ], mode: When::Update);
    $validator->add(rule: ['on' => When::Create, 'message' => 'create'], name: 'email', field: 'email');
    $validator->add('state', [
        'inList' => ['on' => When::Update, 'rule' => ['inList', ['create', 'update']]],
        'notBlank' => ['on' => static fn(array $context): bool => $context['newRecord']],
    ]);
}
