<?php

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

return function (RouteBuilder $routes): void {
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder) {
        $builder->connect('/', ['controller' => 'Articles', 'action' => 'index']);
        $builder->connect('/pages/*', ['controller' => 'Pages', 'action' => 'display']);

        // Add this
        // New route we're adding for our tagged action.
        // The trailing `*` tells CakePHP that this action has
        // passed parameters.
        $builder->scope('/articles', function (RouteBuilder $builder) {
            $builder->connect('/tagged/*', ['controller' => 'Articles', 'action' => 'tags']);
        });

        $builder->fallbacks();
    });
    $routes->scope('/api', function (RouteBuilder $builder): void {
        // No $builder->applyMiddleware() here.
             // Parse specified extensions from URLs
        $builder->setExtensions(['json']);

        $builder->connect('/articles', ['prefix' => 'api', 'controller' => 'Articles', 'action' => 'index']);

        $builder->connect('/users', ['prefix' => 'api', 'controller' => 'Users', 'action' => 'index']);

        $builder->connect('/tags', ['prefix' => 'api', 'controller' => 'Tags', 'action' => 'index']);

        // $builder->connect('/articles', ['prefix' => 'api', 'controller' => 'Articles', 'action' => 'index']);

    });


};
