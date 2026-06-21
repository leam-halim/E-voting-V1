<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Auth::index');

// Auth Routes
$routes->get('/auth', 'Auth::index');
$routes->post('/auth/login', 'Auth::login');
$routes->get('/auth/logout', 'Auth::logout');
$routes->get('/auth/activate', 'Auth::activateView');
$routes->post('/auth/activate', 'Auth::activateProcess');

// Dashboard & Settings
$routes->get('/dashboard', 'Dashboard::index');
$routes->post('/dashboard/settings', 'Dashboard::saveSettings');
$routes->get('/dashboard/report', 'Dashboard::downloadReport');

// Candidate CRUD (Admin)
$routes->get('/candidate', 'Candidate::index');
$routes->get('/candidate/create', 'Candidate::create');
$routes->post('/candidate/store', 'Candidate::store');
$routes->get('/candidate/edit/(:num)', 'Candidate::edit/$1');
$routes->post('/candidate/update/(:num)', 'Candidate::update/$1');
$routes->get('/candidate/delete/(:num)', 'Candidate::delete/$1');

// Vote (User)
$routes->get('/vote', 'Vote::index');
$routes->post('/vote/store', 'Vote::store');

// Verify (Admin & User)
$routes->get('/verify', 'Verify::index');

// User Management (Admin)
$routes->get('/user', 'User::index');
$routes->get('/user/create', 'User::create');
$routes->post('/user/store', 'User::store');
$routes->get('/user/edit/(:num)', 'User::edit/$1');
$routes->post('/user/update/(:num)', 'User::update/$1');
$routes->get('/user/delete/(:num)', 'User::delete/$1');
$routes->get('/user/verify/(:num)', 'User::verifyAccount/$1');
$routes->get('/user/token/(:num)', 'User::generateToken/$1');
