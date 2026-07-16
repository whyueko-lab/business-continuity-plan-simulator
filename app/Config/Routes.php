<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Dashboard::index');
$routes->post('/incident/internet','Incident::internet');
$routes->post('/incident/server','Incident::server');
$routes->post('/incident/power','Incident::power');
$routes->post('/incident/recover','Incident::recover');
$routes->get('/history','History::index');