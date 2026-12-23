<?php

namespace App\Model;

use App\Workflow\Schedule as When;
use Cake\Validation\Validator;

function configure(Validator $validator): When
{
    $validator->requirePresence('email', 'create');

    return new When();
}

-----
<?php

namespace App\Model;

use App\Workflow\Schedule as When;
use Cake\Validation\Validator;

function configure(Validator $validator): When
{
    $validator->requirePresence('email', \Cake\Validation\Enum\When::Create);

    return new When();
}
