<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ========== LOGIN / LOGOUT ==========
$routes->group('', ['filter' => 'csrf'], static function ($routes) {
    $routes->get('/', 'AuthController::showLogin');
    $routes->post('login', 'AuthController::login');
    $routes->post('logout', 'AuthController::logout');
});

// ========== HARUS LOGIN (admin & staff) ==========
$routes->group('', ['filter' => ['csrf', \App\Filters\AuthFilter::class]], static function ($routes) {
    $routes->get('products', 'ProductController::index');
    $routes->post('products', 'ProductController::store');

    // ========== KHUSUS ADMIN ==========
    $routes->group('', ['filter' => \App\Filters\AdminFilter::class], static function ($routes) {
        $routes->get('products/trash', 'ProductController::trash');
        $routes->post('products/(:num)/restore', 'ProductController::restore/$1');
        $routes->post('products/(:num)/force-delete', 'ProductController::forceDelete/$1');

        $routes->get('products/download-pdf', 'ProductController::downloadPdf');
        $routes->get('products/export-excel', 'ProductController::exportExcel');

        $routes->post('products/(:num)/update', 'ProductController::update/$1');
        $routes->post('products/(:num)/delete', 'ProductController::delete/$1');
    });
});
