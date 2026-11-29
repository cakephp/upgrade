<?php
declare(strict_types=1);

namespace App\Container;

use Cake\Core\Container;
use League\Container\ReflectionContainer;

class ContainerUsage
{
    public function build(): \Cake\Container\Container
    {
        $container = new \Cake\Container\Container();
        $container->delegate(new \Cake\Container\ReflectionContainer());

        return $container;
    }
}
