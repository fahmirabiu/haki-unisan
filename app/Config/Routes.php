<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->get('/', 'PublicController::landing');
$routes->get('dashboard-public', 'PublicController::dashboard');
$routes->get('tentang-sentra-haki', 'PublicController::about');

$routes->group('', ['filter' => 'guest'], static function ($routes) {
    $routes->get('login', 'AuthController::login');
    $routes->post('login', 'AuthController::attemptLogin');
    $routes->get('register', 'AuthController::register');
    $routes->post('register', 'AuthController::attemptRegister');
});

$routes->get('logout', 'AuthController::logout', ['filter' => 'auth']);

$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');
    $routes->get('pengajuan', 'Admin\SubmissionController::index');
    $routes->get('pengajuan/(:num)', 'Admin\SubmissionController::show/$1');
    $routes->post('pengajuan/(:num)/status', 'Admin\SubmissionController::updateStatus/$1');
    $routes->post('pengajuan/(:num)/delete', 'Admin\SubmissionController::delete/$1');
    $routes->post('pengajuan/(:num)/inventori', 'Admin\InventoryController::addFromSubmission/$1');

    $routes->get('inventori', 'Admin\InventoryController::dashboard');
    $routes->get('inventori/data', 'Admin\InventoryController::index');
    $routes->get('inventori/laporan', 'Admin\InventoryController::reports');
    $routes->get('inventori/laporan/export', 'Admin\InventoryController::exportReport');
    $routes->get('inventori/create', 'Admin\InventoryController::create');
    $routes->post('inventori/store', 'Admin\InventoryController::store');
    $routes->post('inventori/bulk', 'Admin\InventoryController::bulk');
    $routes->get('inventori/file/(:segment)', 'Admin\InventoryController::downloadFile/$1');
    $routes->get('inventori/(:num)', 'Admin\InventoryController::show/$1');
    $routes->get('inventori/(:num)/edit', 'Admin\InventoryController::edit/$1');
    $routes->post('inventori/(:num)/update', 'Admin\InventoryController::update/$1');
    $routes->post('inventori/(:num)/delete', 'Admin\InventoryController::delete/$1');
    $routes->get('inventori/(:num)/cetak', 'Admin\InventoryController::printDetail/$1');
    $routes->get('inventori/(:num)/export-pdf', 'Admin\InventoryController::exportDetailPdf/$1');
    $routes->get('inventori/(:num)/download-sertifikat', 'Admin\InventoryController::downloadCertificate/$1');
    $routes->get('inventori/(:num)/download-semua', 'Admin\InventoryController::downloadAll/$1');
});

$routes->group('dosen', ['filter' => 'role:dosen'], static function ($routes) {
    $routes->get('dashboard', 'Dosen\DashboardController::index');
    $routes->get('pengajuan', 'Dosen\SubmissionController::index');
    $routes->get('pengajuan/(:num)', 'Dosen\SubmissionController::show/$1');
    $routes->post('pengajuan/(:num)/status', 'Dosen\SubmissionController::updateStatus/$1');
});

$routes->group('mahasiswa', ['filter' => 'role:mahasiswa'], static function ($routes) {
    $routes->get('dashboard', 'Mahasiswa\DashboardController::index');
    $routes->get('pengajuan', 'Mahasiswa\SubmissionController::index');
    $routes->get('pengajuan/create', 'Mahasiswa\SubmissionController::create');
    $routes->post('pengajuan/store', 'Mahasiswa\SubmissionController::store');
    $routes->get('pengajuan/(:num)', 'Mahasiswa\SubmissionController::show/$1');
    $routes->get('pengajuan/(:num)/edit', 'Mahasiswa\SubmissionController::edit/$1');
    $routes->post('pengajuan/(:num)/update', 'Mahasiswa\SubmissionController::update/$1');
    $routes->post('pengajuan/(:num)/delete', 'Mahasiswa\SubmissionController::delete/$1');
    $routes->post('pengajuan/(:num)/submit', 'Mahasiswa\SubmissionController::submit/$1');
});
