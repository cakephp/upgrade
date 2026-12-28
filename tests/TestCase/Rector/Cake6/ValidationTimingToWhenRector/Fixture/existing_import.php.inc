<?php

namespace App\Model;

use Cake\Validation\Enum\When as ValidationWhen;
use Cake\Validation\Validator;

function configure(Validator $validator): void
{
    $validator->requirePresence('email', 'create');
    $validator->requirePresence('name', ValidationWhen::Update);
}

-----
<?php

namespace App\Model;

use Cake\Validation\Enum\When as ValidationWhen;
use Cake\Validation\Validator;

function configure(Validator $validator): void
{
    $validator->requirePresence('email', ValidationWhen::Create);
    $validator->requirePresence('name', ValidationWhen::Update);
}
