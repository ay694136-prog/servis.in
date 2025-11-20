<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('p', 'Home::index');
$routes->get('z', 'about::tentang');
$routes->get('a', 'Ig::kami');
$routes->get('b', 'produk::katalog');
$routes->get('/users', 'User::index');
$routes->get('/katalog', 'Katalog::index');
$routes->get('bengkel', 'servis::in');