<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ==========================================
// 1. PUBLIC ROUTES (Tanpa Filter)
// ==========================================
$routes->get('/', 'Home::index');
$routes->get('/tentang', 'Home::tentang');

// ==========================================
// 2. AUTHENTICATION ROUTES (Guest Only)
// ==========================================
$routes->group('', ['filter' => 'guest'], function($routes) {
    $routes->get('/login', 'AuthenticateController::index');
    $routes->post('/login/process', 'AuthenticateController::loginProcess');
    $routes->get('/register', 'AuthenticateController::register');
    $routes->post('/register/process', 'AuthenticateController::process');
});

// Logout (Bisa diakses jika sudah login)
$routes->post('/logout', 'AuthenticateController::logout');

// ==========================================
// 3. CUSTOMER / AUTH ROUTES (User Biasa)
// ==========================================
$routes->group('', ['filter' => 'auth'], function($routes) {
    // Profile & Checkout
    $routes->get('/profile', 'UserController::index');
    $routes->get('/co', 'TransaksiController::index');
    $routes->post('/checkout/process', 'CheckoutController::process');
    $routes->get('/invoice/(:num)', 'CheckoutController::invoice/$1');
    $routes->get('/checkout/success/(:num)', 'CheckoutController::invoice/$1');

    // Shopping Cart (Keranjang Belanja)
    $routes->group('cart', function($routes) {
        $routes->post('add', 'CartController::add');
        $routes->get('get', 'CartController::getCart');
        $routes->post('update', 'CartController::update');
        $routes->post('delete', 'CartController::delete');
    });

    // RajaOngkir API Data
    $routes->group('ongkir', function($routes) {
        $routes->get('provinces', 'OngkirController::provinces');
        $routes->get('cities/(:any)', 'OngkirController::cities/$1');
        $routes->get('districts/(:any)', 'OngkirController::districts/$1');
        $routes->get('villages/(:any)', 'OngkirController::villages/$1');
        $routes->post('cost', 'OngkirController::cost');
    });
});

// ==========================================
// 4. ADMIN & MANAGEMENT ROUTES (Auth + Role Admin)
// ==========================================
$routes->group('', ['filter' => ['auth', 'role']], function($routes) {
    
    // Rute Legacy Dashboard (Direct Base URL)
    $routes->get('/dashboard', 'AdminController::index');
    $routes->get('/stok', 'AdminController::stok');
    $routes->get('/transaksi', 'AdminController::transaksi');
    $routes->get('/pelanggan', 'AdminController::pelanggan');
    $routes->get('/kategori', 'KategoriController::index');
    $routes->get('/produk', 'ProdukController::index');

    // Tampilan Utama Halaman Settings Super Admin
    $routes->get('/settings', 'AdminController::settings');

    // Admin Group Prefix (/admin/...)
    $routes->group('admin', function($routes) {
        
        // AJAX Dashboard Filters
        $routes->get('dashboard/filter-penjualan', 'AdminController::filterPenjualan');
        $routes->get('dashboard/filter-chart', 'AdminController::filterChart');

        // Laporan
        $routes->get('export-laporan', 'AdminController::exportLaporan');

        // Manajemen Kategori
        $routes->group('kategori', function($routes) {
            $routes->post('store', 'KategoriController::store');
            $routes->post('update/(:num)', 'KategoriController::update/$1');
            $routes->get('delete/(:num)', 'KategoriController::delete/$1');
        });

        // Manajemen Produk
        $routes->group('produk', function($routes) {
            $routes->post('store', 'ProdukController::store');
            $routes->post('update/(:num)', 'ProdukController::update/$1');
            $routes->get('delete/(:num)', 'ProdukController::delete/$1');
        });

        // Manajemen Logistik & Transaksi Pesanan
        $routes->group('transaksi', function($routes) {
            $routes->get('/', 'AdminController::transaksi');
            $routes->post('update-status', 'AdminController::updateStatus');
        });

        // Fitur Otoritas & Manajemen Akun (Settings Super Admin)
        // SUDAH DIGABUNG DAN DIBERSIHKAN
        $routes->group('settings', function($routes) {
            $routes->post('add-admin', 'AdminController::addAdmin');
            $routes->get('delete-admin/(:num)', 'AdminController::deleteAdmin/$1');
            $routes->get('delete-user/(:num)', 'AdminController::deleteUser/$1');
        });
    });
});