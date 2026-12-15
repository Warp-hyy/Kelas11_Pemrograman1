<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Auth::login');
$routes->get('login', 'Auth::login', ['as' => 'login']);
$routes->post('login', 'Auth::attempt', ['as' => 'login.attempt']);
$routes->post('logout', 'Auth::logout', ['as' => 'logout']);
$routes->get('beranda', 'Home::index', ['as' => 'home']);
$routes->get('mahasiswa', 'Mahasiswa::index', ['as' => 'mahasiswa.index']);
$routes->get('mahasiswa/new', 'Mahasiswa::create', ['as' => 'mahasiswa.create']);
$routes->post('mahasiswa', 'Mahasiswa::store', ['as' => 'mahasiswa.store']);
$routes->get('mahasiswa/(:num)/edit', 'Mahasiswa::edit/$1', ['as' => 'mahasiswa.edit']);
$routes->post('mahasiswa/(:num)', 'Mahasiswa::update/$1', ['as' => 'mahasiswa.update']);
$routes->post('mahasiswa/(:num)/delete', 'Mahasiswa::delete/$1', ['as' => 'mahasiswa.delete']);
