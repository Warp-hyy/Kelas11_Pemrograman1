<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('login', 'Home::login');
$routes->get('dashboard', 'Pengguna::index');
$routes->get('pengguna', 'Pengguna::index');
$routes->get('pengguna/create', 'Pengguna::create');
$routes->post('pengguna', 'Pengguna::store');
$routes->get('pengguna/edit/(:num)', 'Pengguna::edit/$1');
$routes->post('pengguna/update/(:num)', 'Pengguna::update/$1');
$routes->post('pengguna/delete/(:num)', 'Pengguna::delete/$1');
