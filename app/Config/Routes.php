<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Home::index');
$routes->get('/login', 'StoreOwnerController::login', ['as' => 'login']);
$routes->get('/register', 'StoreOwnerController::registerView', ['as' => 'register']);
$routes->post('/storeOwner/login', 'StoreOwnerController::authenticate');
$routes->post('/storeOwner/register', 'StoreOwnerController::register');
$routes->post('/logout', 'StoreOwnerController::logout');
$routes->get('/dashboard', 'DashboardController::index', ['filter' => 'session']);
$routes->get('/dashboard/products/new', 'DashboardController::addProduct', ['filter' => 'session']);
$routes->get('/dashboard/counters', 'DashboardController::counters', ['filter' => 'session']);
$routes->get('/dashboard/sales', 'DashboardController::sales', ['filter' => 'session']);
$routes->post('/counters', 'StoreOwnerController::createCounter', ['filter' => 'session']);
$routes->get('/counter', 'CounterController::index', ['filter' => 'session']);
$routes->post('/counter/cart', 'CounterController::addToCart', ['filter' => 'session']);
$routes->post('/counter/cart/remove', 'CounterController::removeFromCart', ['filter' => 'session']);
$routes->post('/counter/cart/clear', 'CounterController::clearCart', ['filter' => 'session']);
$routes->post('/counter/checkout', 'CounterController::checkout', ['filter' => 'session']);
$routes->get('/counter/cart-state', 'CounterController::cartState', ['filter' => 'session']);
$routes->get('/counter/monitor', 'CounterController::monitor', ['filter' => 'session']);
$routes->post('/products', 'ProductController::create', ['filter' => 'session']);
$routes->post('/products/(:num)/update', 'ProductController::update/$1', ['filter' => 'session']);
$routes->post('/products/(:num)/delete', 'ProductController::delete/$1', ['filter' => 'session']);