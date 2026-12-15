<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::attempt');
$routes->post('/logout', 'Auth::logout', ['filter' => 'auth']);

$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/dashboard', 'Dashboard::index');
    $routes->get('/dashboard/create', 'Dashboard::create');
    $routes->post('/dashboard/store', 'Dashboard::store');
    $routes->get('/dashboard/edit/(:num)', 'Dashboard::edit/$1');
    $routes->post('/dashboard/update/(:num)', 'Dashboard::update/$1');
    $routes->post('/dashboard/delete/(:num)', 'Dashboard::delete/$1');
});
