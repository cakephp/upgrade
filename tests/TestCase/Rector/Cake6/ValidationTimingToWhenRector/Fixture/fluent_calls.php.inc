<?php

use Cake\Validation\Validator as CakeValidator;

function configure(CakeValidator $validator, CakeValidator $child, ?CakeValidator $optional): void
{
    $validator
        ->requirePresence('email', 'create')
        ->allowEmptyFor('bio', CakeValidator::EMPTY_STRING, CakeValidator::WHEN_UPDATE)
        ->email('email', true, 'create', 'update');
    $validator->notEmptyString(when: 'update', field: 'name', message: 'create');
    $validator->requirePresence(mode: CakeValidator::WHEN_CREATE, field: 'name');
    $validator->requirePresence('name', when: 'update', mode: 'create');
    $validator->addNested('profile', $child, null, 'create');
    $validator->field('bio')->allowEmpty(allowEmpty: 'update');
    $validator->field('email')->requirePresence(CakeValidator::WHEN_CREATE);
    $optional?->REQUIREPRESENCE('optional', 'update');
}

class ContactValidator extends CakeValidator
{
    public function configure(): void
    {
        $this->requirePresence('email', self::WHEN_CREATE);
        $this->NOTBLANK('email', null, 'update');
    }
}

-----
<?php

use Cake\Validation\Enum\When;
use Cake\Validation\Validator as CakeValidator;

function configure(CakeValidator $validator, CakeValidator $child, ?CakeValidator $optional): void
{
    $validator
        ->requirePresence('email', When::Create)
        ->allowEmptyFor('bio', CakeValidator::EMPTY_STRING, When::Update)
        ->email('email', true, 'create', When::Update);
    $validator->notEmptyString(when: When::Update, field: 'name', message: 'create');
    $validator->requirePresence(mode: When::Create, field: 'name');
    $validator->requirePresence('name', when: When::Update, mode: When::Create);
    $validator->addNested('profile', $child, null, When::Create);
    $validator->field('bio')->allowEmpty(allowEmpty: When::Update);
    $validator->field('email')->requirePresence(When::Create);
    $optional?->REQUIREPRESENCE('optional', When::Update);
}

class ContactValidator extends CakeValidator
{
    public function configure(): void
    {
        $this->requirePresence('email', When::Create);
        $this->NOTBLANK('email', null, When::Update);
    }
}
