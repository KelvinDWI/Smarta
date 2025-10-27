<?php

namespace App\Models;

use CodeIgniter\Model;

class PresensiModel extends Model
{
    protected $db, $builder;
    protected $table = 'presensi';
    protected $primaryKey = 'id';
    protected $allowedFields = ['id_siswa', 'tanggal_masuk', 'jam_masuk', 'foto_masuk', 'tanggal_keluar', 'jam_keluar', 'foto_keluar'];
    protected $useTimestamps = true;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->builder = $this->db->table('presensi');
    }

    public function getDataPresensi($id_siswa, $tanggal_dari = false, $tanggal_sampai = false, $print = false, $perPage = 10)
    {
        $pager = service('pager');
        $pager->setPath('rekap-presensi', 'rekap');

        $page = (@$_GET['page_rekap']) ? $_GET['page_rekap'] : 1;
        $offset = ($page - 1) * $perPage;

        $this->builder->select('presensi.*, siswa.nisn, siswa.nama, siswa.id_lokasi_presensi, lokasi_presensi.nama_lokasi as lokasi_presensi, lokasi_presensi.jam_masuk as jam_masuk_sekolah');
        $this->builder->join('siswa', 'siswa.id = presensi.id_siswa');
        $this->builder->join('lokasi_presensi', 'lokasi_presensi.id = siswa.id_lokasi_presensi');
        $this->builder->where('presensi.id_siswa', $id_siswa);
        $this->builder->orderBy('presensi.tanggal_masuk', 'DESC');

        $total = 0;

        if ($tanggal_dari || $tanggal_sampai) {
            $this->builder->where('tanggal_masuk BETWEEN ' . "'" . $tanggal_dari . "'" . ' AND ' . "'" . $tanggal_sampai . "'");
        }

        $countQuery = clone $this->builder;
        $total = $countQuery->countAllResults();

        if ($print) {
            $result = $this->builder->get()->getResult();
        } else {
            $result = $this->builder->get($perPage, $offset)->getResult();
        }

        return [
            'rekap-presensi' => $result,
            'links' => $pager->makeLinks($page, $perPage, $total, 'my_pagination', 0, 'rekap'),
            'total' => $total,
            'perPage' => $perPage,
            'page' => $page,
        ];
    }

    public function cekPresensiMasuk($id_siswa, $tanggal_hari_ini, $hitung = false)
    {
        $condition = [
            'id_siswa' => $id_siswa,
            'tanggal_masuk' => $tanggal_hari_ini,
        ];

        if ($hitung) {
            return $this->where($condition)->countAllResults();
        } else {
            return $this->getWhere($condition)->getFirstRow();
        }
    }

    public function getDataPresensiHarian($tanggal_dari = false, $tanggal_sampai = false, $print = false, $perPage = 10)
    {
        $pager = service('pager');
        $pager->setPath('laporan-presensi-harian', 'harian');

        $page = (@$_GET['page_harian']) ? $_GET['page_harian'] : 1;
        $offset = ($page - 1) * $perPage;

        $this->builder = $this->db->table('presensi');
        $this->builder->select('presensi.*, siswa.nisn, siswa.nama, siswa.id_lokasi_presensi, lokasi_presensi.nama_lokasi as lokasi_presensi, lokasi_presensi.jam_masuk as jam_masuk_sekolah');
        $this->builder->join('siswa', 'siswa.id = presensi.id_siswa');
        $this->builder->join('lokasi_presensi', 'lokasi_presensi.id = siswa.id_lokasi_presensi');
        $this->builder->join('users', 'users.id = siswa.id'); // asumsi ada relasi siswa → users untuk role
        $this->builder->orderBy('tanggal_masuk', 'DESC');

        $tanggal_sekarang = date('Y-m-d');

        if ($tanggal_dari || $tanggal_sampai) {
            $this->builder->where('presensi.tanggal_masuk BETWEEN ' . "'" . $tanggal_dari . "'" . ' AND ' . "'" . $tanggal_sampai . "'");
        } else {
            $this->builder->where('presensi.tanggal_masuk = ' . "'" . $tanggal_sekarang . "'");
        }

        // Filter berdasarkan role user yang login
        if (!in_groups('admin')) {
            // Kalau bukan admin, berarti guru → hanya lihat siswa
            // Asumsikan role_id untuk siswa = 3, bisa sesuaikan
            $this->builder->where('users.id', 3);
        }

        $countQuery = clone $this->builder;
        $total = $countQuery->countAllResults();

        if ($print) {
            $result = $this->builder->get()->getResult();
        } else {
            $result = $this->builder->get($perPage, $offset)->getResult();
        }

        return [
            'laporan-harian' => $result,
            'links' => $pager->makeLinks($page, $perPage, $total, 'my_pagination', 0, 'harian'),
            'total' => $total,
            'perPage' => $perPage,
            'page' => $page,
        ];
    }

    public function getDataPresensiBulanan($filter_bulan = false, $filter_tahun = false, $print = false, $perPage = 10)
    {
        $pager = service('pager');
        $pager->setPath('laporan-presensi-bulanan', 'bulanan');

        $page = (@$_GET['page_bulanan']) ? $_GET['page_bulanan'] : 1;
        $offset = ($page - 1) * $perPage;

        $this->builder = $this->db->table('presensi');
        $this->builder->select('presensi.*, siswa.nisn, siswa.nama, siswa.id_lokasi_presensi, lokasi_presensi.nama_lokasi as lokasi_presensi, lokasi_presensi.jam_masuk as jam_masuk_sekolah, users.id');
        $this->builder->join('siswa', 'siswa.id = presensi.id_siswa');
        $this->builder->join('lokasi_presensi', 'lokasi_presensi.id = siswa.id_lokasi_presensi');
        $this->builder->join('users', 'users.id = presensi.id_siswa'); // asumsi id_siswa = users.id
        $this->builder->orderBy('tanggal_masuk', 'DESC');

        $bulan_sekarang = date('Y-m');

        if ($filter_bulan || $filter_tahun) {
            $bulan_filter = $filter_tahun . '-' . str_pad($filter_bulan, 2, '0', STR_PAD_LEFT);
            $this->builder->where('DATE_FORMAT(presensi.tanggal_masuk, "%Y-%m") =', $bulan_filter);
        } else {
            $this->builder->where('DATE_FORMAT(presensi.tanggal_masuk, "%Y-%m") =', $bulan_sekarang);
        }

        // Filter role: jika bukan admin, hanya ambil siswa
        if (!in_groups('admin')) {
            // ganti 3 dengan role_id siswa yang sesuai
            $this->builder->where('users.id', 3);
        }

        $countQuery = clone $this->builder;
        $total = $countQuery->countAllResults();

        if ($print) {
            $result = $this->builder->get()->getResult();
        } else {
            $result = $this->builder->get($perPage, $offset)->getResult();
        }

        return [
            'laporan-bulanan' => $result,
            'links' => $pager->makeLinks($page, $perPage, $total, 'my_pagination', 0, 'bulanan'),
            'total' => $total,
            'perPage' => $perPage,
            'page' => $page,
        ];
    }

    public function getMinYear()
    {
        $builder = $this->db->table('presensi');
        $builder->selectMin('YEAR(tanggal_masuk)', 'min_year');
        $query = $builder->get();

        $result = $query->getRow();

        return $result ? $result->min_year : null;
    }

    public function getMinDate($id_siswa = false)
    {
        $builder = $this->db->table('presensi');

        if ($id_siswa) {
            $builder->where('presensi.id_siswa', $id_siswa);
        }

        $builder->selectMin('tanggal_masuk', 'min_date');
        $query = $builder->get();

        $result = $query->getRow();

        return $result ? $result->min_date : null;
    }

    public function getDataPresensiHariIni()
    {
        $builder = $this->db->table('presensi');
        $builder->select('presensi.*');
        $query = $builder->where('tanggal_masuk', date('Y-m-d'))->get();
        return $query->getNumRows();
    }
}
