<?php

namespace App\Controllers;

use App\Models\JurusanModel;
use App\Models\UsersModel;

class Jurusan extends BaseController
{
    protected $usersModel;
    protected $jurusanModel;

    public function __construct()
    {
        $this->usersModel = new UsersModel();
        $this->jurusanModel = new JurusanModel();
    }

    public function index(): string
    {
        $jurusanModel = $this->jurusanModel->getJurusan();

        $currentPage = $this->request->getVar('page_jurusan') ? $this->request->getVar('page_jurusan') : 1;
        $keyword = $this->request->getGet('keyword');
        if (!empty($keyword)) {
            $jurusanModel = $this->jurusanModel->getJurusan(false, $keyword);
        }
        if (empty($keyword)) {
            $keyword = '';
        }

        $data_jurusan = $jurusanModel['jurusan'];
        $pager = $jurusanModel['links'];
        $total = $jurusanModel['total'];
        $perPage = $jurusanModel['perPage'];

        $data = [
            'title' => 'Data Jurusan',
            'user_profile' => $this->usersModel->getUserInfo(user_id()),
            'data_jurusan' => $data_jurusan,
            'currentPage' => $currentPage,
            'pager' => $pager,
            'total' => $total,
            'perPage' => $perPage,
            'keyword' => $keyword,
        ];

        return view('jurusan/index', $data);
    }

    public function pencarianJurusan()
    {
        $currentPage = $this->request->getVar('page_jurusan') ? $this->request->getVar('page_jurusan') : 1;

        $keyword = $this->request->getGet('keyword');
        if (empty($keyword)) {
            $keyword = '';
        }

        $data = [
            'data_jurusan' => $this->jurusanModel->getJurusan(false, $keyword)['jurusan'],
            'currentPage' => $currentPage,
            'pager' => $this->jurusanModel->getJurusan(false, $keyword)['links'],
            'total' => $this->jurusanModel->getJurusan(false, $keyword)['total'],
            'perPage' => $this->jurusanModel->getJurusan(false, $keyword)['perPage'],
        ];

        return view('jurusan/hasil-pencarian', $data);
    }

    public function store()
    {
        $rules = [
            'jurusan' => [
                'rules' => 'required|is_unique[jurusan.jurusan]',
                'errors' => [
                    'required' => 'mohon isi nama jurusan baru',
                    'is_unique' => 'nama jurusan sudah terdaftar',
                ]
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/jurusan')->withInput();
        }

        $newJurusan = $this->request->getVar('jurusan');
        $slug = url_title($newJurusan, '-', true);

        $this->jurusanModel->save([
            'jurusan' => $newJurusan,
            'slug' => $slug,
        ]);

        session()->setFlashdata('berhasil', 'Data Jurusan ' . $newJurusan . ' Berhasil Ditambahkan');
        return redirect()->to('/jurusan');
    }

    public function edit($slug)
    {
        $data_jurusan = $this->jurusanModel->getJurusan($slug)['jurusan'];

        if (empty($data_jurusan)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data Jurusan ' . $slug . ' Tidak Ditemukan');
        }

        $data = [
            'title' => 'Edit Data Jurusan',
            'user_profile' => $this->usersModel->getUserInfo(user_id()),
            'jurusan' => $data_jurusan,
        ];

        return view('jurusan/edit', $data);
    }

    public function update()
    {
        $rules = [
            'jurusan' => [
                'rules' => 'required|is_unique[jurusan.jurusan]',
                'errors' => [
                    'required' => 'mohon isi nama jurusan baru',
                    'is_unique' => 'nama jurusan sudah terdaftar',
                ]
            ],
        ];

        $id = $this->request->getVar('id');
        $slug = $this->request->getVar('slug');
        if (!$this->validate($rules)) {
            return redirect()->to('/jurusan/' . $slug)->withInput();
        }

        $jurusan = $this->request->getVar('jurusan');
        $slug = url_title($jurusan, '-', true);

        $this->jurusanModel->save([
            'id' => $id,
            'jurusan' => $jurusan,
            'slug' => $slug,
        ]);

        session()->setFlashdata('berhasil', 'Data Jurusan ' . $jurusan . ' Berhasil Diupdate');
        return redirect()->to('/jurusan');
    }

    public function delete($id)
    {
        $this->jurusanModel->delete($id);

        session()->setFlashdata('berhasil', 'Data Jurusan Berhasil Dihapus');
        return redirect()->to('/jurusan');
    }
}
