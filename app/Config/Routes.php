<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Login::login');
$routes->post('/login', 'Login::aksi_login');
$routes->get('/home', 'Home::index');
$routes->get('/register', 'Register::register');
$routes->post('/register/save', 'Register::saveRegister');

$routes->get('/user', 'User::index');
$routes->get('/user/create', 'User::create');
$routes->post('/user/store', 'User::store');
$routes->get('/user/edit/(:num)', 'User::edit/$1');
$routes->post('/user/update/(:num)', 'User::update/$1');
$routes->get('user/delete/(:num)', 'User::hapus/$1');

$routes->post('/inputlevel', 'Level::input');
$routes->get('/editlevel/(:num)', 'Level::editview/$1');
$routes->post('/simpanlevel', 'Level::simpan');
$routes->get('/deletelevel/(:num)', 'Level::hapus/$1');

// Customer Routes (replaces siswa)
$routes->post('/inputcustomer', 'Siswa::input');
$routes->get('/editcustomer/(:num)', 'Siswa::editview/$1');
$routes->post('/simpancustomer', 'Siswa::simpan');
$routes->get('/deletecustomer/(:num)', 'Siswa::hapus/$1');

// Field (Lapangan) Management Routes
$routes->get('/lapangan', 'Lapangan::index');
$routes->get('/inputlapangan', 'Lapangan::create');
$routes->post('/simpanlapangan', 'Lapangan::store');
$routes->get('/editlapangan/(:num)', 'Lapangan::edit/$1');
$routes->post('/savelapangan', 'Lapangan::update');
$routes->get('/deletelapangan/(:num)', 'Lapangan::delete/$1');

// Booking Routes (Soccer Reservation)
$routes->get('/pengaduan', 'Pengaduan::index');
$routes->post('/pengaduan/input', 'Pengaduan::input');
$routes->get('/pengaduan/editview/(:num)', 'Pengaduan::editview/$1');
$routes->post('/simpanduan', 'Pengaduan::simpan');
$routes->get('/hapusaduan/(:num)', 'Pengaduan::hapus/$1');
$routes->get('/pengaduan/confirm/(:num)', 'Pengaduan::confirm/$1');
$routes->get('/pengaduan/cancel/(:num)', 'Pengaduan::cancel/$1');


// Manage Booking Routes
$routes->get('/manage-pengaduan', 'ManagePengaduan::index');
$routes->get('/manage-booking', 'ManagePengaduan::index');
$routes->get('/manage-pengaduan/detail/(:num)', 'ManagePengaduan::detail/$1');
$routes->get('/manage-pengaduan/edit/(:num)', 'ManagePengaduan::edit/$1');
$routes->post('/manage-pengaduan/update', 'ManagePengaduan::update');
$routes->get('/manage-pengaduan/delete/(:num)', 'ManagePengaduan::delete/$1');
$routes->get('/manage-pengaduan/confirm/(:num)', 'ManagePengaduan::confirm/$1');
$routes->get('/manage-pengaduan/cancel/(:num)', 'ManagePengaduan::cancel/$1');
$routes->get('/manage-pengaduan/complete/(:num)', 'ManagePengaduan::complete/$1');
$routes->get('manage-pengaduan/bayar/(:num)', 'ManagePengaduan::bayar_booking/$1');
$routes->post('/manage-pengaduan/simpan-bukti', 'ManagePengaduan::simpan_bukti');


$routes->get('/hak-akses', 'HakAkses::index');
$routes->get('/hak_akses', 'HakAkses::index');
$routes->get('/hak_akses/tambah_form', 'HakAkses::tambah_form');
$routes->post('/hak_akses/aksi_tambah_form', 'HakAkses::aksi_tambah_form');
$routes->get('/hak_akses/edit_form/(:num)', 'HakAkses::edit_form/$1');
$routes->post('/hak_akses/aksi_edit_form', 'HakAkses::aksi_edit_form');
$routes->get('/hak_akses/aksi_delete_form/(:num)', 'HakAkses::aksi_delete_form/$1');
$routes->get('/hak_akses/tambah_level_permission', 'HakAkses::tambah_level_permission');
$routes->post('/hak_akses/aksi_tambah_level', 'HakAkses::aksi_tambah_level');
$routes->get('/hak_akses/edit_level_permission/(:num)', 'HakAkses::edit_level_permission/$1');
$routes->post('/hak_akses/aksi_edit_level', 'HakAkses::aksi_edit_level');
$routes->get('/hak_akses/aksi_delete_level/(:num)', 'HakAkses::aksi_delete_level/$1');
$routes->get('/hak_akses/assign_user_level', 'HakAkses::assign_user_level');
$routes->post('/hak_akses/aksi_assign_user_level', 'HakAkses::aksi_assign_user_level');
$routes->get('/hak_akses/get_permissions_by_level/(:num)', 'HakAkses::get_permissions_by_level/$1');
$routes->get('/hak_akses/get_user_level/(:num)', 'HakAkses::get_user_level/$1');
$routes->get('/hak_akses/get_form_data/(:num)', 'HakAkses::get_form_data/$1');
$routes->get('/hak_akses/get_level_data/(:num)', 'HakAkses::get_level_data/$1');
$routes->get('/hak_akses/get_all_forms', 'HakAkses::get_all_forms');

// Activity Log Routes
$routes->get('/log-activity', 'LogActivity::index');
$routes->get('/my-logs', 'LogActivity::userLogs');
$routes->get('/user-logs/(:num)', 'LogActivity::userLogs/$1');

// Laporan Routes
$routes->get('/laporan', 'Laporan::index');
$routes->get('/laporan/export-pdf', 'Laporan::exportPDF');
$routes->get('/laporan/export-excel', 'Laporan::exportExcel');

$routes->get('logout', 'Login::logout');
