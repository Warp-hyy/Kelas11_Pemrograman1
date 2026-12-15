<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('register', 'Auth::registerForm', ['filter' => 'auth:guest']);
$routes->post('register', 'Auth::register', ['filter' => ['auth:guest', 'csrf']]);
$routes->get('login', 'Auth::loginForm', ['filter' => 'auth:guest']);
$routes->post('login', 'Auth::login', ['filter' => ['auth:guest', 'csrf']]);
$routes->post('logout', 'Auth::logout', ['filter' => 'csrf']);
$routes->get('akun', 'Account::index', ['filter' => 'auth']);

$routes->get('pengguna', 'Pengguna::index', ['filter' => 'auth:admin']);
$routes->get('pengguna/tambah', 'Pengguna::createForm', ['filter' => 'auth:admin']);
$routes->post('pengguna', 'Pengguna::create', ['filter' => ['auth:admin', 'csrf']]);
$routes->get('pengguna/(:num)/ubah', 'Pengguna::edit/$1', ['filter' => 'auth:admin']);
$routes->post('pengguna/(:num)', 'Pengguna::update/$1', ['filter' => ['auth:admin', 'csrf']]);
$routes->post('pengguna/(:num)/hapus', 'Pengguna::delete/$1', ['filter' => ['auth:admin', 'csrf']]);
