<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');

$routes->group('', ['filter' => 'csrf'], static function ($routes): void {
    $routes->get('login', 'AuthController::loginForm');
    $routes->post('login', 'AuthController::login');
    $routes->get('forgot-password', 'AuthController::forgotPasswordForm');
    $routes->post('forgot-password', 'AuthController::forgotPassword');
    $routes->get('register', 'AuthController::registerForm');
    $routes->post('register', 'AuthController::register');
    $routes->post('logout', 'AuthController::logout');
});

$routes->group('mahasiswa', ['filter' => ['csrf', 'auth']], static function ($routes): void {
    $routes->get('/', 'Mahasiswa::index');
    $routes->get('baru', 'Mahasiswa::new');
    $routes->post('/', 'Mahasiswa::create');
    $routes->get('(:num)/edit', 'Mahasiswa::edit/$1');
    $routes->post('(:num)', 'Mahasiswa::update/$1');
    $routes->post('(:num)/hapus', 'Mahasiswa::delete/$1');
});
