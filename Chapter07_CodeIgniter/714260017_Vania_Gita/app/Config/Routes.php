<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::authenticate');
$routes->get('setup', 'Auth::setup');
$routes->post('setup', 'Auth::createFirstUser');
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'auth']);
$routes->get('barang', 'Barang::index', ['filter' => 'auth']);
$routes->get('barang/tambah', 'Barang::createForm', ['filter' => 'auth']);
$routes->post('barang', 'Barang::create', ['filter' => 'auth']);
$routes->get('barang/(:num)/edit', 'Barang::edit/$1', ['filter' => 'auth']);
$routes->post('barang/(:num)', 'Barang::update/$1', ['filter' => 'auth']);
$routes->post('barang/(:num)/hapus', 'Barang::delete/$1', ['filter' => 'auth']);
$routes->post('logout', 'Auth::logout');
