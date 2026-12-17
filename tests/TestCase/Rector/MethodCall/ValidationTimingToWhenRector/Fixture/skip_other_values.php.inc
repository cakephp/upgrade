<?php

use Cake\Validation\Enum\When;
use Cake\Validation\Validator;

class OtherValidator
{
    public const WHEN_CREATE = 'create';

    public function requirePresence(string $field, string $mode): void
    {
    }

    public function add(string $field, string $name, array $rule): void
    {
    }
}

class CustomValidator extends Validator
{
    public const WHEN_CREATE = 'custom';

    public function checkTransition(string $field, string $when): void
    {
    }
}

function configureCustomValidator(CustomValidator $validator): void
{
    $validator->checkTransition('state', when: 'create');
}

function configure(Validator $validator, OtherValidator $other, mixed $mode, array $args): void
{
    $validator->requirePresence('email', When::Create);
    $validator->requirePresence('email', false);
    $validator->requirePresence('email', mode: $mode);
    $validator->requirePresence('email', CustomValidator::WHEN_CREATE);
    $validator->requirePresence('email', OtherValidator::WHEN_CREATE);
    $validator->requirePresence(...$args);
    $validator->requirePresence(...);
    $validator->requirePresence([...['mode' => 'create']]);
    $validator->notEmptyString('email', 'create');
    $validator->email('email', when: null);
    $validator->inList('state', ['create', 'update']);
    $validator->inList('state', ['create', 'update'], 'create');
    $validator->add('field', 'rule', ['on' => $mode, 'pass' => ['on' => 'create']]);
    $other->requirePresence('email', 'create');
    $other->add('email', 'email', ['on' => 'create']);
    $label = Validator::WHEN_CREATE;
}
