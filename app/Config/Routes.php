<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Public routes
$routes->get('/', 'Home::index');
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::doLogin');
$routes->get('/logout', 'Auth::logout');

// Protected routes (memerlukan login)
$routes->group('', ['filter' => 'auth'], function($routes) {
    
    // Dashboard routes
    $routes->get('/dashboard', 'Dashboard::index');
    $routes->get('/dashboard/perusahaan', 'Dashboard::ViewPerusahaan');
    $routes->get('/dashboard/perusahaan/(:segment)', 'Dashboard::viewPerusahaan/$1');
    $routes->get('/dashboard/detail/(:num)', 'Dashboard::detailPerusahaan/$1');
    
    // Laporan tahunan
    $routes->get('/laporan/tahunan', 'Dashboard::laporanTahunan');
    $routes->get('/laporan/tahunan/(:num)', 'Dashboard::laporanTahunan/$1');
    $routes->get('/laporan/export/(:num)', 'Dashboard::exportLaporanTahunan/$1');
    
    // Import routes
    $routes->get('/import', 'ImportController::index');
    $routes->post('/import/perusahaan', 'ImportController::importPerusahaan');
    $routes->post('/import/lkpm', 'ImportController::importLkpm');
    $routes->get('/import/template/(:segment)', 'ImportController::downloadTemplate/$1');
    
    // Notifikasi routes
    $routes->post('/notifikasi/kirim', 'NotifikasiController::kirimNotifikasi');
    $routes->get('/notifikasi/riwayat', 'NotifikasiController::riwayat');
    
    // API routes untuk AJAX
    $routes->group('api', function($routes) {
        $routes->get('statistik', 'Api::getStatistik');
        $routes->get('perusahaan', 'Api::getPerusahaan');
        $routes->get('perusahaan/(:num)', 'Api::getDetailPerusahaan/$1');
        $routes->get('laporan/triwulan/(:num)/(:num)', 'Api::getLaporanTriwulan/$1/$2');
    });
});

// Cron job route (sebaiknya dilindungi dengan token/IP whitelist)
$routes->get('/cron/notifikasi', 'NotifikasiController::cronKirimNotifikasi');