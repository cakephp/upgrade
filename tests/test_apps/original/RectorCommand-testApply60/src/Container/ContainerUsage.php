<?php
declare(strict_types=1);

namespace App\Container;

use Cake\Core\Container;
use League\Container\ReflectionContainer;

class ContainerUsage
{
    public function build(): Container
    {
        $container = new Container();
        $container->delegate(new ReflectionContainer());

        return $container;
    }
}
