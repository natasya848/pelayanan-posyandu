<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/admin', 'Admin::index');
$routes->get('/admin/health-data', 'Admin::healthData');
$routes->get('/admin/rekap', 'Admin::rekapPosyandu');
$routes->get('/admin/analytics', 'Admin::analytics');
$routes->get('/login', 'Login::index');
$routes->post('/login/aksi_login', 'Login::aksi_login'); 
$routes->get('/logout', 'Logout::index');
$routes->get('/register', 'Register::index');
$routes->post('/register/aksi_register', 'Register::aksi_register'); 
$routes->post('/register/kirimWAAktivasi', 'Register::kirimWAAktivasi');

$routes->get('/aktivasi', 'Aktivasi::aktivasi');
$routes->post('/aktivasi/cek', 'Aktivasi::cek');
$routes->post('aktivasi/kirimulang', 'Aktivasi::kirimUlangKode');

$routes->get('/notifikasi', 'Notifikasi::index');
$routes->get('/notifikasi/hapus/(:num)', 'Notifikasi::hapus/$1');

$routes->get('/user', 'User::index');
$routes->get('/user/edit/(:num)', 'User::edit_user/$1');
$routes->get('/user/edit_petugas/(:num)', 'User::edit_petugas/$1');
$routes->post('/user/update_petugas/(:num)', 'User::update_petugas/$1');
$routes->get('/user/tambah', 'User::tambah');
$routes->post('/user/simpan', 'User::simpan');
$routes->get('/user/detail/(:num)', 'User::detail/$1');

$routes->group('obat', function($routes) {
    $routes->get('/', 'Obat::index');
    $routes->get('tambah', 'Obat::tambah');
    $routes->post('simpan', 'Obat::simpan');
    $routes->get('edit/(:num)', 'Obat::edit/$1');
    $routes->post('update/(:num)', 'Obat::update/$1');
    $routes->get('hapus/(:num)', 'Obat::hapus/$1');
    $routes->get('prediksi', 'Obat::prediksi');
});

$routes->group('jadwal_slot', function($routes) {
    $routes->get('/', 'Jadwal_slot::index');                      
    $routes->get('tambah', 'Jadwal_slot::tambah');                
    $routes->post('simpan', 'Jadwal_slot::simpan');               
    $routes->get('edit/(:num)', 'Jadwal_slot::edit/$1');          
    $routes->post('update/(:num)', 'Jadwal_slot::update/$1');     
    $routes->get('hapus/(:num)', 'Jadwal_slot::hapus/$1');        
    $routes->get('getLayananDetail/(:num)', 'Jadwal_slot::getLayananDetail/$1'); 
});

$routes->group('booking', function($routes) {
    $routes->get('/', 'Booking::index');
    $routes->get('tambah', 'Booking::tambah');
    $routes->post('simpan', 'Booking::simpan');
    $routes->get('edit/(:num)', 'Booking::edit/$1');
    $routes->post('update/(:num)', 'Booking::update/$1');
    $routes->get('detail/(:num)', 'Booking::detail/$1');
    $routes->get('hapus/(:num)', 'Booking::hapus/$1');
    $routes->post('updateStatus/(:num)', 'Booking::updateStatus/$1');
    $routes->get('getProfilByUser/(:num)', 'Booking::getProfilByUser/$1');
    $routes->get('getSlotByLayananTanggal/(:num)/(:any)', 'Booking::getSlotByLayananTanggal/$1/$2');
});

$routes->group('masyarakat', function($routes) {
    $routes->get('/', 'Masyarakat::index');
    $routes->get('layanan', 'Masyarakat::layanan');
    $routes->get('booking/(:num)', 'Masyarakat::booking/$1');
    $routes->post('simpan_booking', 'Masyarakat::simpan_booking');
    $routes->get('getSlotByLayananTanggal/(:num)/(:segment)', 'Masyarakat::getSlotByLayananTanggal/$1/$2');
    $routes->get('profil', 'Masyarakat::profil');
    $routes->post('edit_profil_user', 'Masyarakat::edit_profil_user');
    $routes->get('tambah_profil/(:segment)', 'Masyarakat::tambah_profil/$1');
    $routes->post('simpan_profil', 'Masyarakat::simpan_profil');
    $routes->get('edit_profil/(:segment)/(:num)', 'Masyarakat::edit_profil/$1/$2');
    $routes->post('update_profil/(:segment)/(:num)', 'Masyarakat::update_profil/$1/$2');
    $routes->get('hapus_profil/(:segment)/(:num)', 'Masyarakat::hapus_profil/$1/$2');
});





$routes->get('/profil_balita', 'Profil_balita::index');
$routes->get('/profil_balita/tambah', 'Profil_balita::tambah');
$routes->post('/profil_balita/simpan', 'Profil_balita::simpan');
$routes->get('/profil_balita/edit/(:num)', 'Profil_balita::edit/$1');
$routes->post('/profil_balita/update/(:num)', 'Profil_balita::update/$1');
$routes->get('/profil_balita/hapus/(:num)', 'Profil_balita::hapus/$1');
$routes->get('/profil_balita/detail/(:num)', 'Profil_balita::detail/$1');

$routes->get('/profil_ibuhamil', 'Profil_ibuhamil::index');
$routes->get('/profil_ibuhamil/tambah', 'Profil_ibuhamil::tambah');
$routes->post('/profil_ibuhamil/simpan', 'Profil_ibuhamil::simpan');
$routes->get('/profil_ibuhamil/edit/(:num)', 'Profil_ibuhamil::edit/$1');
$routes->post('/profil_ibuhamil/update/(:num)', 'Profil_ibuhamil::update/$1');
$routes->get('/profil_ibuhamil/hapus/(:num)', 'Profil_ibuhamil::hapus/$1');
$routes->get('/profil_ibuhamil/detail/(:num)', 'Profil_ibuhamil::detail/$1');

$routes->get('/profil_umum', 'Profil_umum::index');
$routes->get('/profil_umum/tambah', 'Profil_umum::tambah');
$routes->post('/profil_umum/simpan', 'Profil_umum::simpan');
$routes->get('/profil_umum/edit/(:num)', 'Profil_umum::edit/$1');
$routes->post('/profil_umum/update/(:num)', 'Profil_umum::update/$1');
$routes->get('/profil_umum/hapus/(:num)', 'Profil_umum::hapus/$1');
$routes->get('/profil_umum/detail/(:num)', 'Profil_umum::detail/$1');

$routes->get('/layanan', 'layanan::index');
$routes->get('/layanan/tambah', 'layanan::tambah');
$routes->post('/layanan/simpan', 'layanan::simpan');
$routes->get('/layanan/edit/(:num)', 'layanan::edit/$1');
$routes->post('/layanan/update/(:num)', 'layanan::update/$1');
$routes->get('/layanan/hapus/(:num)', 'layanan::hapus/$1');
$routes->get('/layanan/detail/(:num)', 'layanan::detail/$1');

$routes->get('/layanan_balita', 'layanan_balita::index');
$routes->get('/layanan_balita/tambah', 'layanan_balita::tambah');
$routes->post('/layanan_balita/simpan', 'layanan_balita::simpan');
$routes->get('/layanan_balita/edit/(:num)', 'layanan_balita::edit/$1');
$routes->post('/layanan_balita/update', 'layanan_balita::update');
$routes->get('/layanan_balita/hapus/(:num)', 'layanan_balita::hapus/$1');
$routes->get('/layanan_balita/detail/(:num)', 'layanan_balita::detail/$1');

$routes->get('/layanan_ibuhamil', 'layanan_ibuhamil::index');
$routes->get('/layanan_ibuhamil/tambah', 'layanan_ibuhamil::tambah');
$routes->get('layanan/getBooking/(:num)', 'layanan::getBooking/$1');
$routes->post('/layanan_ibuhamil/simpan', 'layanan_ibuhamil::simpan');
$routes->get('/layanan_ibuhamil/edit/(:num)', 'layanan_ibuhamil::edit/$1');
$routes->post('/layanan_ibuhamil/update', 'layanan_ibuhamil::update');
$routes->get('/layanan_ibuhamil/hapus/(:num)', 'layanan_ibuhamil::hapus/$1');
$routes->get('/layanan_ibuhamil/detail/(:num)', 'layanan_ibuhamil::detail/$1');

$routes->get('/layanan_umum', 'layanan_umum::index');
$routes->get('/layanan_umum/tambah', 'layanan_umum::tambah');
$routes->post('/layanan_umum/simpan', 'layanan_umum::simpan');
$routes->get('/layanan_umum/edit/(:num)', 'layanan_umum::edit/$1');
$routes->post('/layanan_umum/update', 'layanan_umum::update');
$routes->get('/layanan_umum/hapus/(:num)', 'layanan_umum::hapus/$1');
$routes->get('/layanan_umum/detail/(:num)', 'layanan_umum::detail/$1');

$routes->get('/chatbot', 'Chatbot::index');
$routes->post('/chatbot/send_message', 'Chatbot::sendMessage');
$routes->get('/chatbot/get_history', 'Chatbot::getHistory');









