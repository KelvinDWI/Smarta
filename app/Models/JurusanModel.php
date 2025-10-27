<?php

namespace App\Models;

use CodeIgniter\Model;

class JurusanModel extends Model
{
    protected $db, $builder;
    protected $table = 'jurusan';
    protected $primaryKey = 'id';
    protected $allowedFields = ['jurusan', 'slug'];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->builder = $this->db->table('jurusan');
    }

    public function getJurusan($slug = false, $keyword = false, $perPage = 10)
    {
        $pager = service('pager');
        $pager->setPath('jurusan', 'jurusan');

        $page = (@$_GET['page_jurusan']) ? $_GET['page_jurusan'] : 1;
        $offset = ($page - 1) * $perPage;

        $this->builder->select('jurusan.*, COUNT(siswa.id) as total_siswa');
        $this->builder->join('siswa', 'siswa.id_jurusan = jurusan.id', 'left');
        $this->builder->groupBy('jurusan.id');
        $this->builder->orderBy('jurusan', 'ASC');

        $total = 0;

        if ($slug) {
            $countQuery = clone $this->builder;
            $total = $countQuery->where('slug', $slug)->countAllResults();

            $result = $this->builder->where('slug', $slug)->get($perPage, $offset)->getRowArray();
        } elseif ($keyword) {
            $countQuery = clone $this->builder;

            $total = $countQuery->like('jurusan', $keyword)
                ->countAllResults();

            $result = $this->builder->like('jurusan', $keyword)
                ->get($perPage, $offset)
                ->getResult();
        } else {
            $result = $this->builder->get($perPage, $offset)->getResult();
            $total = $this->builder->countAllResults();
        }

        return [
            'jurusan' => $result,
            'links' => $pager->makeLinks($page, $perPage, $total, 'my_pagination', 0, 'jurusan'),
            'total' => $total,
            'perPage' => $perPage,
            'page' => $page,
        ];
    }
}
