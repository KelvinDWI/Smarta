<?php

namespace App\Controllers;

use App\Models\KetidakhadiranModel;
use App\Models\SiswaModel;
use App\Models\PresensiModel;
use App\Models\UsersModel;

class Guru extends BaseController
{
    protected $usersModel;
    protected $siswaModel;
    protected $presensiModel;
    protected $ketidakhadiranModel;

    public function __construct()
    {
        $this->usersModel = new UsersModel();
        $this->siswaModel = new SiswaModel();
        $this->presensiModel = new PresensiModel();
        $this->ketidakhadiranModel = new KetidakhadiranModel();
    }

    public function index(): string
    {
        $jumlah_siswa_aktif = $this->siswaModel->getJumlahSiswaAktif();
        $jumlah_siswa_hadir = $this->presensiModel->getDataPresensiHariIni();
        $jumlah_siswa_izin = $this->ketidakhadiranModel->getDataIzinHariIni();
        $jumlah_siswa_alpha = $jumlah_siswa_aktif - ($jumlah_siswa_hadir + $jumlah_siswa_izin);

        $data = [
            'title' => 'Dashboard',
            'user_profile' => $this->usersModel->getUserInfo(user_id()),
            'jumlah_siswa_aktif' => $jumlah_siswa_aktif,
            'jumlah_siswa_hadir' => $jumlah_siswa_hadir,
            'jumlah_siswa_izin' => $jumlah_siswa_izin,
            'jumlah_siswa_alpha' => $jumlah_siswa_alpha,
        ];

        return view('guru/index', $data);
    }
}
