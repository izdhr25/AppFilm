<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/', 'Dashboard::index'); 
$routes->get('/film', 'Film::index');
$routes->get('/film/create', 'Film::create');
$routes->post('/film/store', 'Film::store');
$routes->get('/film/edit/(:num)', 'Film::edit/$1');
$routes->post('/film/update/(:num)', 'Film::update/$1');
$routes->delete('/film/delete/(:num)', 'Film::delete/$1');
