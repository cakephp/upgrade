<?php
declare(strict_types=1);

class RouteTargetExample
{
    public function migrate(Cake\Routing\RouteBuilder $routes, Cake\Routing\Route\Route $route): void
    {
        $routes->add($route);
        $routes->connect(template: '/test');
        $routes->redirect(template: '/a', url: '/b');
        $routes->connect('/test');
    }
}
