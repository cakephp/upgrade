<?php
declare(strict_types=1);

namespace App\Container;

use Cake\Core\ContainerInterface;
use Cake\Core\ServiceProvider;
use League\Container\Argument\Literal\StringArgument;
use League\Container\DefinitionContainerInterface;

class AppServiceProvider extends \Cake\Container\ServiceProvider
{
    protected array $provides = ['app.name'];

    public function services(\Cake\Container\ContainerInterface $container): void
    {
        $container->add('app.name', new \Cake\Container\Argument\Literal\StringArgument('app'));
    }

    public function configure(\Cake\Container\ContainerInterface $container): void
    {
    }
}
