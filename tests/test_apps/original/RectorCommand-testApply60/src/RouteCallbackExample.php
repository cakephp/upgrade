<?php
declare(strict_types=1);

class RouteCallbackExample
{
    public function migrate(Cake\Routing\RouteBuilder $routes, Closure $callback): void
    {
        $routes->plugin('Blog', options: [], callback: $callback);
        $routes->scope('/', [], fn () => true);
        $routes->resources('Posts', ['only' => 'index'], $callback);
        $routes->resources('Posts', options: ['only' => 'index']);
    }
}
