<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('api/productos', 'Productos::index');
$routes->post('api/productos', 'Productos::create');
$routes->put('api/productos/(:num)', 'Productos::update/$1');
$routes->delete('api/productos/(:num)', 'Productos::delete/$1');
$routes->post('api/ventas/procesar', 'Ventas::procesarVenta');
