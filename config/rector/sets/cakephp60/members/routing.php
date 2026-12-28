<?php
declare(strict_types=1);

return [
    'properties' => [
        'Cake\Routing\Router' => [
            '_defaultRouteClass', '_fullBaseUrl', '_collection', '_requestContext', '_namedExpressions',
            '_request', '_initialState', '_urlFilters', '_defaultExtensions', '_routePaths',
        ],
        'Cake\Routing\RouteCollection' => [
            '_routeTable', '_named', '_paths', '_middleware', '_middlewareGroups', '_extensions',
        ],
        'Cake\Routing\RouteBuilder' => [
            '_resourceMap', '_routeClass', '_extensions',
            '_path', '_params', '_namePrefix', '_collection',
        ],
        'Cake\Routing\Route\Route' => [
            '_greedy', '_compiledRoute', '_name', '_extensions',
        ],
        'Cake\Routing\Route\DashedRoute' => ['_inflectedDefaults'],
        'Cake\Routing\Route\InflectedRoute' => ['_inflectedDefaults'],
        'Cake\Routing\Exception\MissingRouteException' => ['_messageTemplateWithMethod'],
    ],
    'methods' => [
        'Cake\Routing\Router' => ['_methodRoute', '_makeRoute', '_applyUrlFilters'],
        'Cake\Routing\RouteBuilder' => ['_methodRoute', '_makeRoute'],
        'Cake\Routing\RouteCollection' => ['_getNames'],
        'Cake\Routing\Route\Route' => [
            '_writeRoute', '_parseExtension', '_parseArgs',
            '_persistParams', '_matchMethod', '_writeUrl',
        ],
        'Cake\Routing\Route\DashedRoute' => ['_camelizePlugin' ,'_dasherize'],
        'Cake\Routing\Route\EntityRoute' => ['_checkEntity'],
        'Cake\Routing\Route\InflectedRoute' => ['_underscore'],
        'Cake\Routing\Middleware\AssetMiddleware' => ['_getAssetFile'],
    ],
];
