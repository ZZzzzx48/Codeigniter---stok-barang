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

// ========= HARUS LOGIN (admin & staff) =========
$routes->group('', ['filter' => [\App\Filters\AuthFilter::class]], static function ($routes) {
    $routes->get('products', 'ProductController::index');
    $routes->post('products', 'ProductController::store');

    // ---> TAMBAHKAN BARIS INI DI SINI <---
    $routes->get('dashboard', 'ProductController::index');

    $routes->post('products', 'ProductController::store');

    // ========= KHUSUS ADMIN =========
    $routes->group('', ['filter' => \App\Filters\AdminFilter::class], static function ($routes) {
        $routes->get('products/trash', 'ProductController::trash');
        // ... (kode admin lainnya) ...
        $routes->post('products/(:num)/delete', 'ProductController::delete/$1');
        $routes->post('products/(:num)/update', 'ProductController::update/$1');
        //Sampah Produk
        $routes->post('products/(:num)/restore', 'ProductController::restore/$1');
        $routes->post('products/(:num)/force-delete', 'ProductController::forceDelete/$1');
        //Export PDF & EXCEL
        // Di dalam grup AdminFilter
        $routes->get('products/download-pdf', 'ProductController::downloadPdf');
        $routes->get('products/export-excel', 'ProductController::exportExcel');
    }); // <-- TUTUP GRUP ADMIN DI SINI

    // ========= TRANSAKSI (Khusus Admin) =========
    $routes->group('transactions', ['filter' => \App\Filters\AuthFilter::class], static function ($routes) {
        $routes->get('/', 'TransactionController::index');
        $routes->post('store', 'TransactionController::store');
        $routes->post('cancel/(:num)', 'TransactionController::cancel/$1');
    }); // <-- TUTUP GRUP TRANSAKSI DI SINI

}); // <-- TUTUP GRUP BESAR (HARUS LOGIN) DI SINI
