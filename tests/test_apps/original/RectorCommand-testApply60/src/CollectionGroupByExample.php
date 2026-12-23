<?php
declare(strict_types=1);

abstract class CollectionGroupByExample implements Cake\Collection\CollectionInterface
{
    abstract public function groupBy(callable|string $path): self;
}
