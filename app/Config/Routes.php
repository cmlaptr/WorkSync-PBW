<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// Rute Publik (Autentikasi)
$routes->get('/', 'AuthController::login');
$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::attemptLogin');
$routes->get('logout', 'AuthController::logout');

// Rute Terproteksi (Wajib Login)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('dashboard', 'DashboardController::index');

    // Menu Tugas (Semua role bisa lihat daftar & detail; aksi dibatasi per role)
    $routes->get('tugas', 'TugasController::index');
    $routes->get('tugas/detail/(:num)', 'TugasController::detail/$1');

    // Khusus Anggota (Pelaksana): Upload hasil kerja
    $routes->post('tugas/upload/(:num)', 'TugasController::uploadHasil/$1', ['filter' => 'role:Anggota']);

    // Khusus Penanggung Jawab (Kepala Divisi): Kelola Tugas & Review
    $routes->group('', ['filter' => 'role:Penanggung Jawab'], static function ($routes) {
        $routes->get('tugas/create', 'TugasController::create');
        $routes->post('tugas/store', 'TugasController::store');
        $routes->get('tugas/edit/(:num)', 'TugasController::edit/$1');
        $routes->post('tugas/update/(:num)', 'TugasController::update/$1');
        $routes->post('tugas/delete/(:num)', 'TugasController::delete/$1');
        $routes->post('tugas/update-status/(:num)', 'TugasController::updateStatus/$1');
        $routes->post('tugas/review/(:num)', 'TugasController::reviewHasil/$1');
        
        $routes->get('kategori', 'KategoriController::index');
        $routes->post('kategori/store', 'KategoriController::store');
        $routes->post('kategori/delete/(:num)', 'KategoriController::delete/$1');
    });

    // Khusus Admin: Kelola User, Divisi, dan Kategori (Tanpa Kelola Tugas)
    $routes->group('', ['filter' => 'role:Admin'], static function ($routes) {
        $routes->get('divisi', 'DivisiController::index');
        $routes->post('divisi/store', 'DivisiController::store');
        $routes->post('divisi/assign-anggota/(:num)', 'DivisiController::assignAnggota/$1');
        $routes->post('divisi/delete/(:num)', 'DivisiController::delete/$1');

        $routes->get('users', 'UserController::index');
        $routes->post('users/store', 'UserController::store');
        $routes->post('users/delete/(:num)', 'UserController::delete/$1');
    });

    // Notifikasi (Dibaca oleh semua user yang login)
    $routes->get('notifikasi/baca/(:num)', 'NotifikasiController::baca/$1');
    $routes->get('notifikasi/baca-semua', 'NotifikasiController::bacaSemua');
});