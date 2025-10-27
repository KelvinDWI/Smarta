<?php

namespace App\Models;

use CodeIgniter\Model;

class SiswaModel extends Model
{
    protected $db, $builder;
    protected $table = 'siswa';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nisn', 'nama', 'jenis_kelamin', 'alamat', 'no_handphone', 'id_jurusan', 'id_lokasi_presensi', 'foto'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->builder = $this->db->table('siswa');
    }

    public function getSiswa($username = false, $filter = false, $print = false, $perPage = 10)
    {
        $pager = service('pager');
        $pager->setPath('data-siswa', 'siswa');

        $page = (@$_GET['page_siswa']) ? $_GET['page_siswa'] : 1;
        $offset = ($page - 1) * $perPage;

        $this->builder->select('siswa.*, users.id as id_user, users.id_siswa, users.username, users.active, users.email, auth_groups.name as role, auth_groups.id as role_id, jurusan.jurusan, lokasi_presensi.nama_lokasi as lokasi_presensi');
        $this->builder->join('users', 'users.id_siswa = siswa.id');
        $this->builder->join('auth_groups_users', 'auth_groups_users.user_id = users.id');
        $this->builder->join('auth_groups', 'auth_groups.id = auth_groups_users.group_id');
        $this->builder->join('jurusan', 'jurusan.id = siswa.id_jurusan');
        $this->builder->join('lokasi_presensi', 'lokasi_presensi.id = siswa.id_lokasi_presensi');
        $this->builder->orderBy('nisn', 'ASC');

        $total = 0;

        if ($username) {
            $countQuery = clone $this->builder;
            $total = $countQuery->where('username', $username)->countAllResults();
        } else if ($filter) {
            $filter_keyword = $filter['keyword'];
            $filter_role = $filter['role'];
            $filter_status = $filter['status'];
            $filter_jenisKelamin = $filter['jenis-kelamin'];
            $filter_jurusan = $filter['jurusan'];
            $filter_lokasi = $filter['lokasi-presensi'];

            if ($filter_role) {
                $this->builder->where('auth_groups.name', $filter_role);
            }

            if ($filter_status == 0 || $filter_status == 1) {
                $this->builder->where('users.active', $filter_status);
            }

            if ($filter_jenisKelamin) {
                $this->builder->where('jenis_kelamin', $filter_jenisKelamin);
            }

            if ($filter_jurusan) {
                $this->builder->where('jurusan', $filter_jurusan);
            }

            if ($filter_lokasi) {
                $this->builder->where('lokasi_presensi.nama_lokasi', $filter_lokasi);
            }

            if ($filter_keyword) {
                $this->builder->groupStart()
                    ->like('nama', $filter_keyword)
                    ->orLike('users.username', $filter_keyword)
                    ->orLike('users.email', $filter_keyword)
                    ->groupEnd();
            }
        }

        $countQuery = clone $this->builder;
        $total = $countQuery->countAllResults();

        if ($print) {
            $result = $this->builder->get()->getResult();
        } else if ($username) {
            $result = $this->builder->where('username', $username)->get($perPage, $offset)->getRow();
        } else {
            $result = $this->builder->get($perPage, $offset)->getResult();
        }

        // $pager->makeLinks($page, $perPage, $total, 'template_name', $segment, 'my-group');
        return [
            'siswa' => $result,
            'links' => $pager->makeLinks($page, $perPage, $total, 'my_pagination', 0, 'siswa'),
            'total' => $total,
            'perPage' => $perPage,
            'page' => $page,
        ];
    }

    public function getNISNSiswa()
    {
        $builder = $this->db->table('siswa');
        $builder->selectMax('nisn', 'latest_nisn');

        $query = $builder->get();
        $result = $query->getRow();

        return $result->latest_nisn;
    }

    public function getJumlahSiswaAktif()
    {
        $builder = $this->db->table('siswa');
        $builder->select('siswa.*, users.id as id_user, users.id_siswa, users.username, users.active, users.email, auth_groups.name as role, auth_groups.id as role_id');
        $builder->join('users', 'users.id_siswa = siswa.id');
        $builder->join('auth_groups_users', 'auth_groups_users.user_id = users.id');
        $builder->join('auth_groups', 'auth_groups.id = auth_groups_users.group_id');
        $builder->where('active', 1)->where("auth_groups.name NOT LIKE 'admin'");
        $query = $builder->get();
        return $query->getNumRows();
    }
}
