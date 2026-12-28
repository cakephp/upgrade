<?php

namespace Cake\Upgrade\Test\TestCase\Rector\Cake3\AppUsesStaticCallToUseStatementRector\Fixture;

\DIFFERENT_APP::uses('NotificationListener', 'Event');

class SkipDifferentStaticCall
{
    public function run()
    {
        $values = new NotificationListener();
    }
}
