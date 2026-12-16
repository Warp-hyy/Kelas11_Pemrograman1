<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Landing::index');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::registerSubmit', ['filter' => 'csrf']);
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::loginSubmit', ['filter' => 'csrf']);
$routes->post('logout', 'Auth::logout', ['filter' => 'csrf']);
$routes->get('mahasiswa', 'Mahasiswa::index', ['filter' => 'auth']);
$routes->get('mahasiswa/tambah', 'Mahasiswa::create', ['filter' => 'auth']);
$routes->post('mahasiswa/simpan', 'Mahasiswa::store', ['filter' => ['auth', 'csrf']]);
$routes->get('mahasiswa/(:num)/edit', 'Mahasiswa::edit/$1', ['filter' => 'auth']);
$routes->post('mahasiswa/(:num)/update', 'Mahasiswa::update/$1', ['filter' => ['auth', 'csrf']]);
$routes->post('mahasiswa/(:num)/hapus', 'Mahasiswa::delete/$1', ['filter' => ['auth', 'csrf']]);
