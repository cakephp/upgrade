<?php

namespace Cake\Upgrade\Test\TestCase\Rector\MethodCall\ValidatorWhenToEnumRector\Fixture;

use Cake\Validation\Validator;

class SomethingElse
{
    public const WHEN_CREATE = 'create';

    public function requirePresence(string $field, string $mode): void
    {
    }
}

class Unrelated
{
    public function run(Validator $validator, SomethingElse $other): void
    {
        // Not a Validator
        $other->requirePresence('title', 'create');
        $value = SomethingElse::WHEN_CREATE;

        // Strings that are not timing values
        $validator->requirePresence('title', true);
        $validator->allowEmptyString('title', 'create');
        $validator->inList('status', ['create', 'update']);
        $validator->add('title', 'custom', ['rule' => 'notBlank', 'message' => 'create']);
    }
}

?>
