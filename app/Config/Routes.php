<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

$routes->get('/guru', 'Guru::index', ['filter' => 'role:admin']);
$routes->post('/waktu', 'Home::getWaktu');
$routes->get('/waktu', function () {
    return redirect()->to('/guru');
});
$routes->get('/', 'Home::index', ['filter' => 'role:guru,siswa']);

$routes->get('/jurusan', 'Jurusan::index', ['filter' => 'role:guru,admin']);
$routes->post('/jurusan/store', 'Jurusan::store', ['filter' => 'role:guru,admin']);
$routes->get('/cari-jurusan', 'Jurusan::pencarianJurusan', ['filter' => 'role:guru,admin']);
$routes->get('/jurusan/(:segment)', 'Jurusan::edit/$1', ['filter' => 'role:guru,admin']);
$routes->post('/jurusan/update', 'Jurusan::update', ['filter' => 'role:guru,admin']);
$routes->delete('/jurusan/(:num)', 'Jurusan::delete/$1', ['filter' => 'role:guru,admin']);

$routes->get('/lokasi-presensi', 'LokasiPresensi::index', ['filter' => 'role:guru,admin']);
$routes->get('/tambah-lokasi-presensi', 'LokasiPresensi::add', ['filter' => 'role:guru,admin']);
$routes->post('/lokasi-presensi/store', 'LokasiPresensi::store', ['filter' => 'role:guru,admin']);
$routes->get('/cari-lokasi', 'LokasiPresensi::pencarianLokasi', ['filter' => 'role:guru,admin']);
$routes->get('/lokasi-presensi/edit/(:segment)', 'LokasiPresensi::edit/$1', ['filter' => 'role:guru,admin']);
$routes->post('/lokasi-presensi/update', 'LokasiPresensi::update', ['filter' => 'role:guru,admin']);
$routes->delete('/lokasi-presensi/(:num)', 'LokasiPresensi::delete/$1', ['filter' => 'role:guru,admin']);
$routes->get('/lokasi-presensi/(:any)', 'LokasiPresensi::detail/$1', ['filter' => 'role:guru,admin']);
$routes->post('/lokasi-presensi/excel', 'LokasiPresensi::dataLokasiExcel', ['filter' => 'role:guru,admin']);

$routes->get('/data-siswa', 'Siswa::index', ['filter' => 'role:guru,admin']);
$routes->get('/tambah-data-siswa', 'Siswa::add', ['filter' => 'role:guru,admin']);
$routes->post('/data-siswa/store', 'Siswa::store', ['filter' => 'role:guru,admin']);
$routes->get('/cari-siswa', 'Siswa::pencarianSiswa', ['filter' => 'role:guru,admin']);
$routes->get('/data-siswa/edit/(:segment)', 'Siswa::edit/$1', ['filter' => 'role:guru,admin']);
$routes->post('/data-siswa/update', 'Siswa::update', ['filter' => 'role:guru,admin']);
$routes->get('/data-siswa/(:any)', 'Siswa::detail/$1', ['filter' => 'role:guru,admin']);
$routes->delete('/data-siswa/(:num)', 'Siswa::delete/$1', ['filter' => 'role:guru,admin']);
$routes->post('/hapus-foto/(:segment)', 'Siswa::hapusFoto/$1', ['filter' => 'role:guru,admin']);
$routes->post('/data-siswa/excel', 'Siswa::dataSiswaExcel', ['filter' => 'role:guru,admin']);

$routes->post('/presensi-masuk', 'Presensi::presensiMasuk');
$routes->post('/presensi-masuk/simpan', 'Presensi::simpanPresensiMasuk');

$routes->post('/presensi-keluar', 'Presensi::presensiKeluar');
$routes->post('/presensi-keluar/simpan', 'Presensi::simpanPresensiKeluar');

$routes->get('/rekap-presensi', 'Presensi::rekapPresensiSiswa', ['filter' => 'role:guru,siswa']);
$routes->get('/laporan-presensi-harian', 'Presensi::laporanHarian', ['filter' => 'role:guru,admin']);
$routes->get('/laporan-presensi-bulanan', 'Presensi::laporanBulanan', ['filter' => 'role:guru,admin']);
$routes->post('/laporan-presensi-harian/excel', 'Presensi::laporanHarianExcel', ['filter' => 'role:guru,admin']);
$routes->post('/laporan-presensi-bulanan/excel', 'Presensi::laporanBulananExcel', ['filter' => 'role:guru,admin']);
$routes->post('/rekap-presensi/excel', 'Presensi::rekapPresensiSiswaExcel', ['filter' => 'role:guru,siswa']);

$routes->get('/ketidakhadiran', 'Ketidakhadiran::index', ['filter' => 'role:guru,siswa']);
$routes->get('/pengajuan-ketidakhadiran', 'Ketidakhadiran::add', ['filter' => 'role:guru,siswa']);
$routes->post('/pengajuan-ketidakhadiran/store', 'Ketidakhadiran::store', ['filter' => 'role:guru,siswa']);
$routes->delete('/ketidakhadiran/(:num)', 'Ketidakhadiran::delete/$1', ['filter' => 'role:guru,siswa']);
$routes->get('/ketidakhadiran/edit/(:num)', 'Ketidakhadiran::edit/$1', ['filter' => 'role:guru,siswa']);
$routes->post('/ketidakhadiran/update', 'Ketidakhadiran::update', ['filter' => 'role:guru,siswa']);
$routes->get('/cari-ketidakhadiran', 'Ketidakhadiran::pencarianKetidakhadiranSiswa', ['filter' => 'role:guru,siswa']);
$routes->post('/ketidakhadiran/excel', 'Ketidakhadiran::dataKetidakhadiranExcel', ['filter' => 'role:guru,siswa']);

$routes->get('/kelola-ketidakhadiran', 'Ketidakhadiran::kelolaKetidakhadiran', ['filter' => 'role:admin']);
$routes->get('/kelola-ketidakhadiran/(:num)', 'Ketidakhadiran::kelolaKetidakhadiranAksi/$1', ['filter' => 'role:admin']);
$routes->post('/kelola-ketidakhadiran/store', 'Ketidakhadiran::updateStatusKetidakhadiran', ['filter' => 'role:admin']);
$routes->post('/kelola-ketidakhadiran/excel', 'Ketidakhadiran::kelolaKetidakhadiranExcel', ['filter' => 'role:admin']);
$routes->get('/cari-data-ketidakhadiran', 'Ketidakhadiran::pencarianDataKetidakhadiran', ['filter' => 'role:admin']);

$routes->get('/profile', 'UserProfile::index');
$routes->get('/profile/edit', 'UserProfile::editProfile');
$routes->post('/profile/hapus-foto', 'UserProfile::hapusFoto');
$routes->post('/profile/update', 'UserProfile::update');

$routes->post('/send-password-token', 'UserProfile::passwordToken');
$routes->post('/send-email-token', 'UserProfile::emailToken');

$routes->get('/change-email', 'UserProfile::changeEmail');
$routes->post('/update-email', 'UserProfile::attemptChangeEmail');
