<?php
declare(strict_types=1);

namespace MyPlugin;

use Cake\Command\Helper\TableHelper;
use Cake\ORM\Locator\LocatorAwareTrait;

/**
 * @phpstan-type Filter array{published: bool}
 */
class SomeTest
{
    use LocatorAwareTrait;

    private \Cake\Console\Helper\TableHelper $Table;

    /**
     * @param Filter $filter
     */
    public function testRenames(array $filter): void
    {
        $table = $this->fetchTable('Articles');
        $results = $table->unhydratedFind()->where($filter);
    }
}
