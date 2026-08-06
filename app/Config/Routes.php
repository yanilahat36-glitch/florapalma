<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Home Landing Route
$routes->get('/', 'Dashboard::index');

// Authentication Routes
$routes->get('auth/login', 'Auth::login');
$routes->post('auth/login', 'Auth::login');
$routes->get('auth/register', 'Auth::register');
$routes->post('auth/register', 'Auth::register');
$routes->get('auth/logout', 'Auth::logout');

// Dashboard Route
$routes->get('dashboard', 'Dashboard::index');

// Modul 1: Data Kebun (CRUD)
$routes->get('kebun', 'Kebun::index');
$routes->get('kebun/create', 'Kebun::create');
$routes->post('kebun/store', 'Kebun::store');
$routes->get('kebun/edit/(:num)', 'Kebun::edit/$1');
$routes->post('kebun/update/(:num)', 'Kebun::update/$1');
$routes->get('kebun/delete/(:num)', 'Kebun::delete/$1');

// Modul 2: Data Blok Kebun (CRUD)
$routes->get('blok', 'Blok::index');
$routes->get('blok/create', 'Blok::create');
$routes->post('blok/store', 'Blok::store');
$routes->get('blok/edit/(:num)', 'Blok::edit/$1');
$routes->post('blok/update/(:num)', 'Blok::update/$1');
$routes->get('blok/delete/(:num)', 'Blok::delete/$1');

// Modul 3: Data Hasil Panen (CRUD)
$routes->get('panen', 'Panen::index');
$routes->get('panen/create', 'Panen::create');
$routes->post('panen/store', 'Panen::store');
$routes->get('panen/edit/(:num)', 'Panen::edit/$1');
$routes->post('panen/update/(:num)', 'Panen::update/$1');
$routes->get('panen/delete/(:num)', 'Panen::delete/$1');
