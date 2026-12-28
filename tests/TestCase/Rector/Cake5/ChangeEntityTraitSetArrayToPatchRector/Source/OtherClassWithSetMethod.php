<?php
declare(strict_types=1);

namespace Cake\Upgrade\Test\TestCase\Rector\Cake5\ChangeEntityTraitSetArrayToPatchRector\Source;

class OtherClassWithSetMethod
{
    public function set(array $arg1): void
    {
    }
}
