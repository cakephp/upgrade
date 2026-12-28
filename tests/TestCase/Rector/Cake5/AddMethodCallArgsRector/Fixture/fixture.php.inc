<?php

namespace Cake\Upgrade\Test\TestCase\Rector\Cake5\AddMethodCallArgsRector\Fixture;

use Cake\Upgrade\Test\TestCase\Rector\Cake5\AddMethodCallArgsRector\Source\SomeModelType;

function addMethodCallArgs()
{
    $object = new SomeModelType();
    $object->getAttribute('paging');
    $object->getAttribute();
}

?>
-----
<?php

namespace Cake\Upgrade\Test\TestCase\Rector\Cake5\AddMethodCallArgsRector\Fixture;

use Cake\Upgrade\Test\TestCase\Rector\Cake5\AddMethodCallArgsRector\Source\SomeModelType;

function addMethodCallArgs()
{
    $object = new SomeModelType();
    $object->getAttribute('paging', '2ndArg', 1, true);
    $object->getAttribute('2ndArg', 1, true);
}

?>
