<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/alumnos', 'Alumnos::index');
$routes->get('/alumnos/create', 'Alumnos::create');
$routes->post('/alumnos/store', 'Alumnos::store');
