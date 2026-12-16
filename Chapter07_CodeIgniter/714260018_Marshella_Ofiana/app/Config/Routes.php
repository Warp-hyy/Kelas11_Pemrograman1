<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('login', 'Auth::index', ['as' => 'login']);
$routes->post('login', 'Auth::attempt', ['filter' => 'csrf']);
$routes->get('setup', 'Auth::setup', ['as' => 'setup']);
$routes->post('setup', 'Auth::createFirstAdmin', ['filter' => 'csrf']);
$routes->post('logout', 'Auth::logout', ['filter' => ['auth', 'csrf']]);

$routes->get('/', 'Home::index', ['as' => 'home']);
$routes->get('dashboard', 'Home::dashboard', ['as' => 'dashboard', 'filter' => 'auth']);
$routes->get('mahasiswa', 'Mahasiswa::index', ['as' => 'mahasiswa.index', 'filter' => 'auth']);
$routes->post('mahasiswa/save', 'Mahasiswa::save', ['filter' => ['auth', 'csrf']]);
$routes->post('mahasiswa/delete', 'Mahasiswa::delete', ['filter' => ['auth', 'csrf']]);

$routes->get('users', 'Users::index', ['filter' => 'admin']);
$routes->post('users/save', 'Users::save', ['filter' => ['admin', 'csrf']]);
$routes->post('users/delete', 'Users::delete', ['filter' => ['admin', 'csrf']]);
