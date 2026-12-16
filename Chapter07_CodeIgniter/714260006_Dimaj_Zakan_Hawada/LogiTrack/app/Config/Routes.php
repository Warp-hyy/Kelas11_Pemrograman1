<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('login', 'Home::login');
$routes->get('dashboard', 'Barang::index');
$routes->post('dashboard', 'Barang::index');
$routes->get('barang', 'Barang::index');
$routes->get('barang/new', 'Barang::new');
$routes->post('barang', 'Barang::create');
$routes->get('barang/(:num)/edit', 'Barang::edit/$1');
$routes->post('barang/(:num)', 'Barang::update/$1');
$routes->post('barang/(:num)/delete', 'Barang::delete/$1');
