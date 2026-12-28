<?php
declare(strict_types=1);

use Cake\Upgrade\Rector\Cake6\ChangeContainerReturnTypeRector;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\Name\RenameClassRector;

return static function (RectorConfig $rectorConfig): void {
    $rectorConfig->rule(ChangeContainerReturnTypeRector::class);

    // ===== Dependency injection: league/container is gone, use Cake\Container =====
    // @see https://github.com/cakephp/cakephp/pull/19559
    $containerClasses = [
        'Argument\ArgumentInterface',
        'Argument\ArgumentResolverInterface',
        'Argument\ArgumentResolverTrait',
        'Argument\DefaultValueArgument',
        'Argument\DefaultValueInterface',
        'Argument\Literal\ArrayArgument',
        'Argument\Literal\BooleanArgument',
        'Argument\Literal\CallableArgument',
        'Argument\Literal\FloatArgument',
        'Argument\Literal\IntegerArgument',
        'Argument\Literal\ObjectArgument',
        'Argument\Literal\StringArgument',
        'Argument\LiteralArgument',
        'Argument\LiteralArgumentInterface',
        'Argument\ResolvableArgument',
        'Argument\ResolvableArgumentInterface',
        'Container',
        'ContainerAwareInterface',
        'ContainerAwareTrait',
        'Definition\Definition',
        'Definition\DefinitionAggregate',
        'Definition\DefinitionAggregateInterface',
        'Definition\DefinitionInterface',
        'Exception\ContainerException',
        'Exception\NotFoundException',
        'Inflector\Inflector',
        'Inflector\InflectorAggregate',
        'Inflector\InflectorAggregateInterface',
        'Inflector\InflectorInterface',
        'ReflectionContainer',
        'ServiceProvider\AbstractServiceProvider',
        'ServiceProvider\BootableServiceProviderInterface',
        'ServiceProvider\ServiceProviderAggregate',
        'ServiceProvider\ServiceProviderAggregateInterface',
        'ServiceProvider\ServiceProviderInterface',
    ];
    $containerRenames = [
        'Cake\Core\Container' => 'Cake\Container\Container',
        'Cake\Core\ContainerInterface' => 'Cake\Container\ContainerInterface',
        'Cake\Core\ServiceProvider' => 'Cake\Container\ServiceProvider',
        'Cake\Container\DefinitionContainerInterface' => 'Cake\Container\ContainerInterface',
        'League\Container\DefinitionContainerInterface' => 'Cake\Container\ContainerInterface',
    ];
    foreach ($containerClasses as $containerClass) {
        $containerRenames['League\\Container\\' . $containerClass] = 'Cake\\Container\\' . $containerClass;
    }
    $rectorConfig->ruleWithConfiguration(RenameClassRector::class, $containerRenames);
};
