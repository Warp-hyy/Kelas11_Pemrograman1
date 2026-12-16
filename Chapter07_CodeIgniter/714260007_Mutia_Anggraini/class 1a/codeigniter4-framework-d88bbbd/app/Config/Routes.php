<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attempt');
$routes->post('logout', 'Auth::logout');

$routes->group('', ['filter' => 'auth'], static function ($routes): void {
    $routes->get('mahasiswa', 'Mahasiswa::index');
    $routes->get('mahasiswa/tambah', 'Mahasiswa::tambah');
    $routes->post('mahasiswa/simpan', 'Mahasiswa::simpan');
    $routes->get('mahasiswa/(:any)/edit', 'Mahasiswa::edit/$1');
    $routes->post('mahasiswa/(:any)/update', 'Mahasiswa::update/$1');
    $routes->post('mahasiswa/(:any)/hapus', 'Mahasiswa::hapus/$1');
});