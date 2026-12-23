<?php
declare(strict_types=1);

class RouteTargetExample
{
    public function migrate(Cake\Routing\RouteBuilder $routes, Cake\Routing\Route\Route $route): void
    {
        $routes->connect($route);
        $routes->connect(route: '/test');
        $routes->redirect(route: '/a', url: '/b');
        $routes->connect('/test');
    }
}
