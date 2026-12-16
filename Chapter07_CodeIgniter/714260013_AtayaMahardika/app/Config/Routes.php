<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('signup', 'Auth::signup');
$routes->post('signup', 'Auth::attemptSignup');
$routes->get('profil', 'Auth::profile', ['filter' => 'auth']);
$routes->post('profil/password', 'Auth::updateProfilePassword', ['filter' => 'auth']);
$routes->post('profil/logout', 'Auth::logout', ['filter' => 'auth']);
$routes->get('kapal', 'Kapal::index', ['filter' => 'auth']);
$routes->get('kapal/create', 'Kapal::create', ['filter' => 'auth']);
$routes->post('kapal/store', 'Kapal::store', ['filter' => 'auth']);
$routes->get('kapal/edit/(:num)', 'Kapal::edit/$1', ['filter' => 'auth']);
$routes->post('kapal/update/(:num)', 'Kapal::update/$1', ['filter' => 'auth']);
$routes->post('kapal/delete/(:num)', 'Kapal::delete/$1', ['filter' => 'auth']);
