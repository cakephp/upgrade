<?php

declare(strict_types=1);

namespace Cake\Upgrade\Test\TestCase\Rector\Cake3\AppUsesStaticCallToUseStatementRector\Fixture;

\App::uses('Component', 'Controller');

class CakeControllerWithStrictTypes
{
}

?>
-----
<?php

declare(strict_types=1);

namespace Cake\Upgrade\Test\TestCase\Rector\Cake3\AppUsesStaticCallToUseStatementRector\Fixture;

use Cake\Controller\Component;

class CakeControllerWithStrictTypes
{
}

?>
