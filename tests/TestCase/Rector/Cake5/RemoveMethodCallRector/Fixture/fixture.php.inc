<?php

namespace Cake\Upgrade\Test\TestCase\Rector\Cake5\RemoveMethodCallRector\Fixture;

use Cake\Upgrade\Test\TestCase\Rector\Cake5\RemoveMethodCallRector\Source\SomeModelType;

function removeMethodCallArgs()
{
    $object = new SomeModelType();
    $object->getAttribute('paging');
    $object->setAttribute('paging', []);
}

?>
-----
<?php

namespace Cake\Upgrade\Test\TestCase\Rector\Cake5\RemoveMethodCallRector\Fixture;

use Cake\Upgrade\Test\TestCase\Rector\Cake5\RemoveMethodCallRector\Source\SomeModelType;

function removeMethodCallArgs()
{
    $object = new SomeModelType();
    $object->setAttribute('paging', []);
}

?>
