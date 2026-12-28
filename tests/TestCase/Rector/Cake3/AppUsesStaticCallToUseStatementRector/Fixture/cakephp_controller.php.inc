<?php

namespace Cake\Upgrade\Test\TestCase\Rector\Cake3\AppUsesStaticCallToUseStatementRector\Fixture;

\App::uses('Component', 'Controller');

class CakeController
{
}

?>
-----
<?php

namespace Cake\Upgrade\Test\TestCase\Rector\Cake3\AppUsesStaticCallToUseStatementRector\Fixture;

use Cake\Controller\Component;

class CakeController
{
}

?>
