<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

// Notes Routes
$routes->group('notes', function($routes) {
    $routes->get('/', 'Notes::index');
    $routes->get('show/(:num)', 'Notes::show/$1');
    $routes->get('create', 'Notes::create');
    $routes->post('store', 'Notes::store');
    $routes->get('edit/(:num)', 'Notes::edit/$1');
    $routes->post('update/(:num)', 'Notes::update/$1');
    $routes->get('delete/(:num)', 'Notes::delete/$1');
});

// Redirect root to notes
$routes->get('/', 'Notes::index');
