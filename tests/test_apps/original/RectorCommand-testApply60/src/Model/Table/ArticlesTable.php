<?php
namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class ArticlesTable extends Table
{
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->requirePresence('title', 'create')
            ->requirePresence(['body' => ['mode' => 'update']])
            ->allowEmptyString('subtitle', null, Validator::WHEN_UPDATE)
            ->add('slug', 'unique', ['rule' => 'validateUnique', 'provider' => 'table', 'on' => 'create']);

        return $validator;
    }
}
