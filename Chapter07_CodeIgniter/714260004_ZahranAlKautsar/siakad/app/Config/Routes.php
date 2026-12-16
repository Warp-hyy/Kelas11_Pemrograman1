<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::store');
$routes->post('logout', 'Auth::logout');

$routes->group('mahasiswa', ['filter' => 'auth'], static function (RouteCollection $routes): void {
    $routes->get('/', 'Mahasiswa::index');
    $routes->get('create', 'Mahasiswa::create');
    $routes->post('/', 'Mahasiswa::store');
    $routes->get('(:num)/edit', 'Mahasiswa::edit/$1');
    $routes->post('(:num)/update', 'Mahasiswa::update/$1');
    $routes->post('(:num)/delete', 'Mahasiswa::delete/$1');
});
