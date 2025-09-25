<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Page d'accueil
$routes->get('/', 'Exams::index');

// Routes d'authentification
$routes->group('auth', function($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::login');
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::register');
    $routes->get('logout', 'Auth::logout');
});

// Routes des épreuves
$routes->group('exams', function($routes) {
    $routes->get('/', 'Exams::index');
    $routes->get('upload', 'Exams::upload');
    $routes->post('upload', 'Exams::upload');
    $routes->get('download/(:num)', 'Exams::download/$1');
});

// Dashboard (nécessite une connexion)
$routes->get('dashboard', 'Exams::dashboard');
