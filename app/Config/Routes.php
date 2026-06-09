<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'Auth::index');
$routes->get('/login', 'Auth::login');
$routes->get('/login/shaka', 'Auth::loginShakaDirect');
$routes->post('/login', 'Auth::selectProfile');
$routes->get('/logout', 'Auth::logout');

// Group routes that require authentication
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    // Dashboard unified entry point
    $routes->get('/dashboard', 'Dashboard::index');
    
    // CRUD Penghuni - Super Admin only
    $routes->group('penghuni', ['filter' => 'role:super_admin'], static function ($routes) {
        $routes->get('/', 'Penghuni::index');
        $routes->get('create', 'Penghuni::create');
        $routes->post('store', 'Penghuni::store');
        $routes->get('edit/(:num)', 'Penghuni::edit/$1');
        $routes->post('update/(:num)', 'Penghuni::update/$1');
        $routes->get('delete/(:num)', 'Penghuni::delete/$1');
    });

    // CRUD Tagihan - Super Admin only
    $routes->group('tagihan', ['filter' => 'role:super_admin'], static function ($routes) {
        $routes->get('/', 'Tagihan::index');
        $routes->get('create', 'Tagihan::create');
        $routes->post('store', 'Tagihan::store');
        $routes->get('edit/(:num)', 'Tagihan::edit/$1');
        $routes->post('update/(:num)', 'Tagihan::update/$1');
        $routes->get('delete/(:num)', 'Tagihan::delete/$1');
    });

    // Pembayaran
    $routes->group('pembayaran', ['filter' => 'role:super_admin,admin_wifi,admin_listrik'], static function ($routes) {
        $routes->get('/', 'Pembayaran::index');
        $routes->post('toggle/(:num)', 'Pembayaran::toggleStatus/$1');
        $routes->post('record', 'Pembayaran::recordPayment');
        $routes->post('partial', 'Pembayaran::recordPartial');
    });

    // Monitoring Tunggakan - Super Admin only
    $routes->get('tunggakan', 'Dashboard::tunggakan', ['filter' => 'role:super_admin']);

    // Laporan - Super Admin only
    $routes->group('laporan', ['filter' => 'role:super_admin'], static function ($routes) {
        $routes->get('/', 'Laporan::index');
        $routes->get('pdf', 'Laporan::exportPdf');
        $routes->get('excel', 'Laporan::exportExcel');
    });
});
