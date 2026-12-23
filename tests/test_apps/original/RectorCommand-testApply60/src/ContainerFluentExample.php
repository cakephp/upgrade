<?php
declare(strict_types=1);

class ContainerFluentExample extends Cake\Container\Container
{
    public function enableAutoWiring(bool $cache = true): void
    {
        parent::enableAutoWiring($cache);
    }

    public function defaultToShared(bool $shared = true): Cake\Container\ContainerInterface
    {
        return parent::defaultToShared($shared);
    }
}
