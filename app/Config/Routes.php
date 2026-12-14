<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->group('api', static function ($routes) {
    $routes->get('productos', 'Productos::index');
    $routes->post('productos', 'Productos::create');
    $routes->put('productos/(:num)', 'Productos::update/$1');
    $routes->delete('productos/(:num)', 'Productos::delete/$1');

    $routes->get('ventas', 'Ventas::index');
    $routes->post('ventas/procesar', 'Ventas::procesarVenta');
});