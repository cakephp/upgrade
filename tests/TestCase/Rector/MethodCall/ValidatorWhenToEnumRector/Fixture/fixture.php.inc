<?php

namespace Cake\Upgrade\Test\TestCase\Rector\MethodCall\ValidatorWhenToEnumRector\Fixture;

use Cake\Validation\ValidationRule;
use Cake\Validation\ValidationSet;
use Cake\Validation\Validator;

class ArticlesTable
{
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->requirePresence('title', 'create')
            ->requirePresence('body', mode: 'update', message: 'Body is required')
            ->requirePresence([
                'author' => ['mode' => 'create', 'message' => 'Author is required'],
                'slug' => ['mode' => Validator::WHEN_UPDATE],
                'published',
                'body' => ['when' => 'update', 'mode' => 'create'],
            ])
            ->requirePresence('summary', when: true, mode: 'create')
            ->allowEmptyString('subtitle', null, 'update')
            ->notEmptyString('title', 'Title is required', Validator::WHEN_CREATE)
            ->allowEmptyFor('summary', Validator::EMPTY_STRING, when: 'create')
            ->email('email', false, null, 'create')
            ->maxLength('title', 100, null, 'update')
            ->notBlank('title', null, static fn(array $context): bool => true)
            ->add('email', 'unique', ['rule' => 'validateUnique', 'provider' => 'table', 'on' => 'create'])
            ->add('title', [
                'length' => ['rule' => ['minLength', 5], 'on' => 'update'],
                'other' => ['rule' => 'notBlank'],
            ]);

        return $validator;
    }

    public function rules(ValidationSet $set): void
    {
        $set->requirePresence('create');
        $set->allowEmpty('update');

        $rule = new ValidationRule(['rule' => 'notBlank', 'on' => 'create']);
    }
}

class AppValidator extends Validator
{
    public function setup(): void
    {
        $this->requirePresence('title', static::WHEN_CREATE);
        $this->notEmptyString('name', null, self::WHEN_UPDATE);
    }
}

?>
-----
<?php

namespace Cake\Upgrade\Test\TestCase\Rector\MethodCall\ValidatorWhenToEnumRector\Fixture;

use Cake\Validation\ValidationRule;
use Cake\Validation\ValidationSet;
use Cake\Validation\Validator;

class ArticlesTable
{
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->requirePresence('title', \Cake\Validation\Enum\When::Create)
            ->requirePresence('body', when: \Cake\Validation\Enum\When::Update, message: 'Body is required')
            ->requirePresence([
                'author' => ['when' => \Cake\Validation\Enum\When::Create, 'message' => 'Author is required'],
                'slug' => ['when' => \Cake\Validation\Enum\When::Update],
                'published',
                'body' => ['when' => \Cake\Validation\Enum\When::Update, 'mode' => \Cake\Validation\Enum\When::Create],
            ])
            ->requirePresence('summary', when: true, mode: \Cake\Validation\Enum\When::Create)
            ->allowEmptyString('subtitle', null, \Cake\Validation\Enum\When::Update)
            ->notEmptyString('title', 'Title is required', \Cake\Validation\Enum\When::Create)
            ->allowEmptyFor('summary', Validator::EMPTY_STRING, when: \Cake\Validation\Enum\When::Create)
            ->email('email', false, null, \Cake\Validation\Enum\When::Create)
            ->maxLength('title', 100, null, \Cake\Validation\Enum\When::Update)
            ->notBlank('title', null, static fn(array $context): bool => true)
            ->add('email', 'unique', ['rule' => 'validateUnique', 'provider' => 'table', 'on' => \Cake\Validation\Enum\When::Create])
            ->add('title', [
                'length' => ['rule' => ['minLength', 5], 'on' => \Cake\Validation\Enum\When::Update],
                'other' => ['rule' => 'notBlank'],
            ]);

        return $validator;
    }

    public function rules(ValidationSet $set): void
    {
        $set->requirePresence(\Cake\Validation\Enum\When::Create);
        $set->allowEmpty(\Cake\Validation\Enum\When::Update);

        $rule = new ValidationRule(['rule' => 'notBlank', 'on' => \Cake\Validation\Enum\When::Create]);
    }
}

class AppValidator extends Validator
{
    public function setup(): void
    {
        $this->requirePresence('title', \Cake\Validation\Enum\When::Create);
        $this->notEmptyString('name', null, \Cake\Validation\Enum\When::Update);
    }
}

?>
