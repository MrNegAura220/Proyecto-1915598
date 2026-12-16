<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('info', 'Info::index');
$routes->get('info/bd', 'Info::bd');
