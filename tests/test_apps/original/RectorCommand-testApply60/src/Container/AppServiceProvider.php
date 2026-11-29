<?php
declare(strict_types=1);

namespace App\Container;

use Cake\Core\ContainerInterface;
use Cake\Core\ServiceProvider;
use League\Container\Argument\Literal\StringArgument;
use League\Container\DefinitionContainerInterface;

class AppServiceProvider extends ServiceProvider
{
    protected array $provides = ['app.name'];

    public function services(ContainerInterface $container): void
    {
        $container->add('app.name', new StringArgument('app'));
    }

    public function configure(DefinitionContainerInterface $container): void
    {
    }
}
