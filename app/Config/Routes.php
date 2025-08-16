<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// Default route
$routes->get('/', 'Auth::login');

// Auth routes
$routes->group('auth', function($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('authenticate', 'Auth::authenticate');
    $routes->get('logout', 'Auth::logout');
});

// Admin routes
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index');

    // Product routes
    $routes->get('products', 'Admin\Products::index');
    $routes->get('products/create', 'Admin\Products::create');
    $routes->post('products/store', 'Admin\Products::store');
    $routes->get('products/edit/(:num)', 'Admin\Products::edit/$1');
    $routes->post('products/update/(:num)', 'Admin\Products::update/$1');
    $routes->delete('products/delete/(:num)', 'Admin\Products::delete/$1');

    // Orders routes
    $routes->get('orders', 'Admin\Orders::index');
    $routes->get('orders/view/(:num)', 'Admin\Orders::view/$1');
});

// API routes
$routes->group('api', function($routes) {
    // Product APIs
    $routes->get('products', 'Api\Products::index');
    $routes->get('products/(:num)', 'Api\Products::show/$1');
    $routes->post('products', 'Api\Products::store');
    $routes->put('products/(:num)', 'Api\Products::update/$1');
    $routes->delete('products/(:num)', 'Api\Products::delete/$1');

    // Cart APIs
    $routes->get('cart', 'Api\Cart::index');
    $routes->post('cart/add', 'Api\Cart::add');
    $routes->put('cart/update/(:num)', 'Api\Cart::update/$1');
    $routes->delete('cart/remove/(:num)', 'Api\Cart::remove/$1');

    // Checkout API
    $routes->post('checkout', 'Api\Checkout::process');
    $routes->post('payment/verify', 'Api\Checkout::verifyPayment');
});

//CORS requests
$routes->options('(:any)', function() {
    return service('response')
            ->setHeader('Access-Control-Allow-Origin', 'http://localhost:8080')
            ->setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS, PUT, DELETE')
            ->setHeader('Access-Control-Allow-Headers', 'Origin, Content-Type, Accept, Authorization')
            ->setStatusCode(200);
});
