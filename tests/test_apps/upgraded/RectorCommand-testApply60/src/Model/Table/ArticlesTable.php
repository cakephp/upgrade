<?php
namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class ArticlesTable extends Table
{
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->requirePresence('title', \Cake\Validation\Enum\When::Create)
            ->requirePresence(['body' => ['when' => \Cake\Validation\Enum\When::Update]])
            ->allowEmptyString('subtitle', null, \Cake\Validation\Enum\When::Update)
            ->add('slug', 'unique', ['rule' => 'validateUnique', 'provider' => 'table', 'on' => \Cake\Validation\Enum\When::Create]);

        return $validator;
    }
}
