<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(false);

$routes->get('/', 'Home::index');

$routes->group('api/v1', ['namespace' => 'App\Controllers\Api'], function ($routes) {

    // Public: login/logout
    $routes->post('users/login', 'UsersController::login');
    $routes->post('users/logout', 'UsersController::logout');

    // Public: index/show
    $publicControllers = [
        // 'roles' => 'RolesController',
    
    ];

    foreach ($publicControllers as $route => $controller) {
        $routes->resource($route, ['controller' => $controller, 'only' => ['index', 'show']]);
    }

    // Protected (Auth)
    $routes->group('', ['filter' => 'auth'], function ($routes) use ($publicControllers) {

        foreach ($publicControllers as $route => $controller) {
            $routes->post($route, "$controller::create");
            $routes->put("$route/(:num)", "$controller::update/$1");
            $routes->delete("$route/(:num)", "$controller::delete/$1");
        }
    });
});