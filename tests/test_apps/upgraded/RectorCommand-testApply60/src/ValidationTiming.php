<?php

use Cake\Validation\Enum\When;
use Cake\Validation\Validator;

function configureValidation(Validator $validator): Validator
{
    return $validator
        ->requirePresence('email', mode: When::Create)
        ->allowEmptyString('nickname', null, When::Update)
        ->add('email', 'email', ['on' => When::Create]);
}
