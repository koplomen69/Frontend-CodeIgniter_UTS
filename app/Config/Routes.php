<?php
// app/Config/Routes.php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Books Routes
$routes->get('/', 'Books::index');
$routes->get('books', 'Books::index');
$routes->get('books/create', 'Books::create');
$routes->post('books/store', 'Books::store');
$routes->get('books/edit/(:num)', 'Books::edit/$1');
$routes->post('books/update/(:num)', 'Books::update/$1');
$routes->post('books/delete/(:num)', 'Books::delete/$1');
$routes->get('books/debug', 'Books::debug');
$routes->get('books/debugEdit/(:num)', 'Books::debugEdit/$1'); // Tambah route debug edit