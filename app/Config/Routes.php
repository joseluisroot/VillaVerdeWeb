<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'HomeController::index');

$routes->group('', function($routes){
    $routes->get('modelos', 'ModelosController::index');
    $routes->get('modelo/(:segment)', 'ModelosController::show/$1'); // $1 = slug
});