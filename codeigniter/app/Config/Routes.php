<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/hello', 'Hello::index');
$routes->get("/mahasiswa", "MahasiswaController::index");
$routes->get("/mahasiswa/create", "MahasiswaController::create");
$routes->post("/mahasiswa", "MahasiswaController::store");
$routes->get("/mahasiswa/(:segment)", "MahasiswaController::show/$1");
$routes->get("/mahasiswa/edit/(:segment)", "MahasiswaController::edit/$1");
$routes->put("/mahasiswa/(:segment)", "MahasiswaController::update/$1");
$routes->delete("/mahasiswa/(:segment)", "MahasiswaController::delete/$1");
