<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('info', 'Info::index');
$routes->get('info/bd', 'Info::bd');

// Rutas del Laboratorio (UT5 · P01 · Parte 6)
$routes->get('laboratorio', 'Laboratorio::index', ['as' => 'lab.index']);
$routes->get('laboratorio/nuevo', 'Laboratorio::nuevo', ['as' => 'lab.nuevo']);
$routes->post('laboratorio', 'Laboratorio::guardar');
$routes->get('laboratorio/ficha/(:num)', 'Laboratorio::ficha/$1', ['as' => 'lab.ficha']);
$routes->get('laboratorio/autor/(:segment)', 'Laboratorio::autor/$1');
$routes->get('laboratorio/idioma/(:alpha)', 'Laboratorio::idioma/$1');
$routes->get('laboratorio/autor/(:segment)/obra/(:num)', 'Laboratorio::obra/$1/$2');
$routes->get('laboratorio/docs/(:any)', 'Laboratorio::documento/$1');
$routes->match(['get', 'post'], 'laboratorio/contacto', 'Laboratorio::contacto');
$routes->get('laboratorio/enlaces', 'Laboratorio::enlaces');

// Grupo admin
$routes->group('admin', static function ($routes) {
    $routes->get('/', 'Admin\Panel::index');
    $routes->get('usuarios', 'Admin\Usuarios::index');
});

// Redirección
$routes->addRedirect('pruebas', 'laboratorio');

// Página 404 personalizada
$routes->set404Override(static function () {
    $proyecto = config('Proyecto');
    return '<h1>404 · Página no encontrada</h1><p>Proyecto de ' . esc($proyecto->alumno) . '</p>';
});
