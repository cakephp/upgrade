<?php

use Cake\Validation\Validator;

function configureValidation(Validator $validator): Validator
{
    return $validator
        ->requirePresence('email', mode: 'create')
        ->allowEmptyString('nickname', null, 'update')
        ->add('email', 'email', ['on' => Validator::WHEN_CREATE]);
}
