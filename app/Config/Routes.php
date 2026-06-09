<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Landing page
$routes->get('/', 'PetaController::landing');
$routes->get('/landing', 'PetaController::landing');

// Halaman peta
$routes->get('/peta', 'PetaController::index');

// API endpoints
$routes->get('/api/fasilitas',        'PetaController::apiFasilitas');
$routes->get('/api/fasilitas/(:num)', 'PetaController::apiDetail/$1');
$routes->get('/api/kecamatan',        'PetaController::apiKecamatan');
$routes->get('/api/rute',             'PetaController::apiRute');
$routes->get('/api/radius',           'PetaController::apiRadius');
$routes->get('/api/terdekat',         'PetaController::apiTerdekat');
$routes->post('/api/ulasan',          'PetaController::apiSimpanUlasan');