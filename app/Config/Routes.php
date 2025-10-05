<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');


$routes->post('api/auth/registrasi', 'Api\RegistrasiController::registrasi');
$routes->post('api/auth/login', 'Api\LoginController::login');
$routes->resource('api/books', ['controller' => 'Api\BooksController']);