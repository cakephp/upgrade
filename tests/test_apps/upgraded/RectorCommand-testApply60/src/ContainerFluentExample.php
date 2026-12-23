<?php
declare(strict_types=1);

class ContainerFluentExample extends Cake\Container\Container
{
    public function enableAutoWiring(bool $cache = true): static
    {
        parent::enableAutoWiring($cache);
        return $this;
    }

    public function defaultToShared(bool $shared = true): static
    {
        return parent::defaultToShared($shared);
    }
}
