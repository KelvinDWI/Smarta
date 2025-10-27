<?php

namespace App\Controllers;

use App\Models\RoleModel;
use App\Models\UsersModel;
use App\Models\JurusanModel;
use App\Models\SiswaModel;
use App\Models\UsersRoleModel;
use App\Models\LokasiPresensiModel;
use Myth\Auth\Models\PermissionModel;
use Myth\Auth\Controllers\AuthController;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Siswa extends BaseController
{
    protected $usersModel;
    protected $siswaModel;
    protected $jurusanModel;
    protected $roleModel;
    protected $lokasiModel;
    protected $usersRoleModel;
    protected $permissionModel;
    protected $foto_default;
    protected $auth;

    public function __construct()
    {
        $this->usersModel = new UsersModel();
        $this->siswaModel = new SiswaModel();
        $this->jurusanModel = new JurusanModel();
        $this->roleModel = new RoleModel();
        $this->lokasiModel = new LokasiPresensiModel();
        $this->usersRoleModel = new UsersRoleModel();
        $this->permissionModel = new PermissionModel();
        $this->foto_default = 'default.jpg';
        $this->auth = new AuthController();
    }

    public function index(): string
    {
        $siswaModel = $this->siswaModel->getSiswa();
        $data_jurusan = $this->jurusanModel->get()->getResultArray();
        $data_lokasi = $this->lokasiModel->get()->getResultArray();
        $data_role = $this->roleModel->findAll();
        $currentPage = $this->request->getVar('page_siswa') ? $this->request->getVar('page_siswa') : 1;

        $filter = [
            'keyword' => $this->request->getGet('keyword'),
            'jurusan' => $this->request->getGet('jurusan'),
            'role' => $this->request->getGet('role'),
            'status' => $this->request->getGet('status'),
            'jenis-kelamin' => $this->request->getGet('jenis-kelamin'),
            'lokasi-presensi' => $this->request->getGet('lokasi-presensi'),
        ];

        if (!empty($filter)) {
            if ($filter['keyword'] === null) {
                $filter['keyword'] = '';
            }
            if ($filter['jurusan'] === null) {
                $filter['jurusan'] = '';
            }
            if ($filter['role'] === null) {
                $filter['role'] = '';
            }
            if ($filter['status'] === null) {
                $filter['status'] = '';
            }
            if ($filter['jenis-kelamin'] === null) {
                $filter['jenis-kelamin'] = '';
            }
            if ($filter['lokasi-presensi'] === null) {
                $filter['lokasi-presensi'] = '';
            }
            $siswaModel = $this->siswaModel->getSiswa(false, $filter);
        }

        $filtered = false;
        if (($filter['jurusan'] !== null && $filter['jurusan'] !== '') || ($filter['role'] !== null && $filter['role'] !== '') || ($filter['status'] !== null && $filter['status'] !== '') || ($filter['jenis-kelamin'] !== null && $filter['jenis-kelamin'] !== '') || ($filter['lokasi-presensi'] !== null && $filter['lokasi-presensi'] !== '')) {
            $filtered = true;
        }

        $data_siswa = $siswaModel['siswa'];
        $pager = $siswaModel['links'];
        $total = $siswaModel['total'];
        $perPage = $siswaModel['perPage'];

        $data = [
            'title' => 'Data User',
            'user_profile' => $this->usersModel->getUserInfo(user_id()),
            'data_siswa' => $data_siswa,
            'data_jurusan' => $data_jurusan,
            'data_lokasi' => $data_lokasi,
            'data_role' => $data_role,
            'currentPage' => $currentPage,
            'pager' => $pager,
            'total' => $total,
            'perPage' => $perPage,
            'isFiltered' => $filtered,
            'filter' => $filter,
        ];

        return view('data_siswa/index', $data, ['escape' => 'html']);
    }

    public function pencarianSiswa()
    {
        $currentPage = $this->request->getVar('page_siswa') ? $this->request->getVar('page_siswa') : 1;

        $filter = [
            'keyword' => $this->request->getGet('keyword'),
            'jurusan' => $this->request->getGet('jurusan'),
            'role' => $this->request->getGet('role'),
            'status' => $this->request->getGet('status'),
            'jenis-kelamin' => $this->request->getGet('jenis-kelamin'),
            'lokasi-presensi' => $this->request->getGet('lokasi-presensi'),
        ];

        if (empty($filter['keyword'])) {
            $filter['keyword'] = '';
        }

        $data = [
            'data_siswa' => $this->siswaModel->getSiswa(false, $filter)['siswa'],
            'currentPage' => $currentPage,
            'pager' => $this->siswaModel->getSiswa(false, $filter)['links'],
            'total' => $this->siswaModel->getSiswa(false, $filter)['total'],
            'perPage' => $this->siswaModel->getSiswa(false, $filter)['perPage'],
        ];

        return view('data_siswa/hasil-pencarian', $data);
    }

    public function dataSiswaExcel()
    {
        $filter = [
            'keyword' => $this->request->getPost('keyword'),
            'jurusan' => $this->request->getPost('jurusan'),
            'role' => $this->request->getPost('role'),
            'status' => $this->request->getPost('status'),
            'jenis-kelamin' => $this->request->getPost('jenis-kelamin'),
            'lokasi-presensi' => $this->request->getPost('lokasi-presensi'),
        ];
        $siswaModel = $this->siswaModel->getSiswa(false, $filter, true);
        $data_siswa = $siswaModel['siswa'];

        $spreadsheet = new Spreadsheet();
        $worksheet = $spreadsheet->getActiveSheet();

        if ($filter['jurusan'] === '') {
            $filter['jurusan'] = 'Semua Jurusan';
        }
        if ($filter['role'] === '') {
            $filter['role'] = 'Semua Role';
        }
        if ($filter['status'] === '') {
            $filter['status'] = 'Semua Status';
        }
        if ($filter['jenis-kelamin'] === '') {
            $filter['jenis-kelamin'] = 'Semua Jenis Kelamin';
        }
        if ($filter['lokasi-presensi'] === '') {
            $filter['lokasi-presensi'] = 'Semua Lokasi Presensi';
        }

        $worksheet->setCellValue('A1', 'Data User');
        $worksheet->setCellValue('A3', 'Filter Jurusan');
        $worksheet->setCellValue('A4', 'Filter Role Akun');
        $worksheet->setCellValue('A5', 'Filter Status');
        $worksheet->setCellValue('A6', 'Filter Jenis Kelamin');
        $worksheet->setCellValue('A7', 'Filter Lokasi Presensi');
        $worksheet->setCellValue('C3', $filter['jurusan']);
        $worksheet->setCellValue('C4', $filter['role']);
        $worksheet->setCellValue('C5', $filter['status']);
        $worksheet->setCellValue('C6', $filter['jenis-kelamin']);
        $worksheet->setCellValue('C7', $filter['lokasi-presensi']);
        $worksheet->setCellValue('A9', '#');
        $worksheet->setCellValue('B9', 'NAMA');
        $worksheet->setCellValue('C9', 'NISN');
        $worksheet->setCellValue('D9', 'JURUSAN');
        $worksheet->setCellValue('E9', 'ROLE AKUN');
        $worksheet->setCellValue('F9', 'USERNAME');
        $worksheet->setCellValue('G9', 'EMAIL');
        $worksheet->setCellValue('H9', 'NO. HANDPHONE');
        $worksheet->setCellValue('I9', 'ALAMAT');
        $worksheet->setCellValue('J9', 'JENIS KELAMIN');
        $worksheet->setCellValue('K9', 'LOKASI PRESENSI');
        $worksheet->setCellValue('L9', 'STATUS');

        $worksheet->mergeCells('A1:L1');
        $worksheet->mergeCells('A3:B3');
        $worksheet->mergeCells('A4:B4');
        $worksheet->mergeCells('A5:B5');
        $worksheet->mergeCells('A6:B6');
        $worksheet->mergeCells('A7:B7');

        $data_start_row = 10;
        $nomor = 1;

        $styleArray = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color' => ['argb' => '00000000'],
                ],
            ]
        ];

        if (!empty($data_siswa)) {
            foreach ($data_siswa as $data) {
                if ($data->active == 0) {
                    $status = 'Belum Aktivasi';
                } else if ($data->active == 1) {
                    $status = 'Sudah Aktivasi';
                }
                $worksheet->setCellValue('A' . $data_start_row, $nomor++);
                $worksheet->setCellValue('B' . $data_start_row, $data->nama);
                $worksheet->setCellValue('C' . $data_start_row, $data->nisn);
                $worksheet->setCellValue('D' . $data_start_row, $data->jurusan);
                $worksheet->setCellValue('E' . $data_start_row, $data->role);
                $worksheet->setCellValue('F' . $data_start_row, $data->username);
                $worksheet->setCellValue('G' . $data_start_row, $data->email);
                $worksheet->setCellValue('H' . $data_start_row, $data->no_handphone);
                $worksheet->setCellValue('I' . $data_start_row, $data->alamat);
                $worksheet->setCellValue('J' . $data_start_row, $data->jenis_kelamin);
                $worksheet->setCellValue('K' . $data_start_row, $data->lokasi_presensi);
                $worksheet->setCellValue('L' . $data_start_row, $status);

                $worksheet->getStyle('A' . $data_start_row - 1 . ':L' . $data_start_row)->applyFromArray($styleArray);
                $worksheet->getStyle('A' . $data_start_row - 1 . ':L' . $data_start_row)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);

                $worksheet->getStyle('I')->getAlignment()->setWrapText(true);
                $data_start_row++;
            }
        } else {
            $worksheet->setCellValue('A' . $data_start_row, 'Tidak Ada Data');
            $worksheet->mergeCells('A' . $data_start_row . ':L' . $data_start_row);
            $worksheet->getStyle('A' . $data_start_row - 1 . ':L' . $data_start_row)->applyFromArray($styleArray);
        }

        $columns = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'J', 'K', 'L'];
        foreach ($columns as $column) {
            $worksheet->getColumnDimension($column)->setAutoSize(true);
        }
        $worksheet->getColumnDimension('I')->setWidth(300, 'px');

        $worksheet->getStyle('A3:C7')->applyFromArray($styleArray);
        $worksheet->getStyle('A3:A7')->getFont()->setBold(true);
        $worksheet->getStyle('A3:C7')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT);
        $worksheet->getStyle('A1')->getFont()->setBold(true);
        $worksheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A1')->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('ffff00');
        $worksheet->getStyle('A9:L9')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
        $worksheet->getStyle('A9:L9')->getFont()->setBold(true);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="SMARTAS_Data User_' . date('Y-m-d-His') . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx');
        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }

    public function detail($username): string
    {
        $data_siswa = $this->siswaModel->getSiswa($username)['siswa'];

        if (empty($data_siswa)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data User ' . $username . ' Tidak Ditemukan');
        }

        $data = [
            'title' => 'Detail Data User ' . $data_siswa->nama,
            'user_profile' => $this->usersModel->getUserInfo(user_id()),
            'data_siswa' => $data_siswa,
        ];

        return view('data_siswa/detail', $data);
    }

    public function add(): string
    {
        $nisn = $this->siswaModel->getNISNSiswa();

if (!empty($nisn)) {
    $parts = explode('-', $nisn);

        if (isset($parts[1])) {
                // Jika format benar (ada tanda "-")
            $nomor_baru = (int)$parts[1] + 1;
        } else {
                // Jika tidak ada tanda "-", ambil 2 digit terakhir sebagai nomor
            $nomor_baru = ((int)substr($nisn, -2)) + 1;
            }
            // Format ulang NISN baru
            $nisn_baru = '22050974' . str_pad($nomor_baru, 2, '0', STR_PAD_LEFT);
        } else {
            // Jika belum ada data sama sekali
            $nisn_baru = '2205097401';
        }

        $data = [
            'title' => 'Tambah Data User: ' . $nisn_baru,
            'user_profile' => $this->usersModel->getUserInfo(user_id()),
            'nisn_baru' => $nisn_baru,
            'jurusan' => $this->jurusanModel->getJurusan()['jurusan'],
            'role' => $this->roleModel->findAll(),
            'lokasi' => $this->lokasiModel->get()->getResultArray(),
        ];

        return view('data_siswa/tambah', $data);
    }

    public function store()
    {
        $rules = [
            'nama' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Mohon isi nama siswa',
                ]
            ],
            'jenis_kelamin' => [
                'rules' => 'required|in_list[Perempuan,Laki-laki]',
                'errors' => [
                    'required' => 'Mohon isi jenis kelamin siswa',
                    'in_list' => 'Mohon pilih jenis kelamin yang tersedia',
                ]
            ],
            'alamat' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Mohon isi alamat domisili siswa',
                ]
            ],
            'no_handphone' => [
                'rules' => 'required|regex_match[/^(?:\+62|62|0)(?:\d{8,15})$/]',
                'errors' => [
                    'required' => 'Mohon isi nomor telepon siswa',
                    'regex_match' => 'Mohon isi nomor telepon dengan 8-15 digit',
                ]
            ],
            'jurusan' => [
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => 'Mohon isi jurusan siswa',
                    'numeric' => 'Mohon pilih jurusan siswa yang tersedia',
                ]
            ],
            'email' => [
                'rules' => 'required|valid_email|is_unique[users.email]',
                'errors' => [
                    'required' => 'Mohon isi alamat email siswa',
                    'valid_email' => 'Mohon isi alamat email yang valid',
                    'is_unique' => 'Alamat email sudah terdaftar',
                ]
            ],
            'lokasi_presensi' => [
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => 'Mohon isi lokasi untuk presensi siswa',
                    'numeric' => 'Mohon pilih lokasi yang tersedia untuk presensi siswa',
                ]
            ],
            'username' => [
                'rules' => 'required|alpha_numeric|min_length[5]|max_length[30]|is_unique[users.username]',
                'errors' => [
                    'required' => 'Mohon isi username untuk akun siswa',
                    'is_unique' => 'Username sudah terdaftar',
                    'min_length' => 'Username harus terdiri dari 5-30 karakter',
                    'max_length' => 'Username harus terdiri dari 5-30 karakter'
                ],
            ],
            'role' => [
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => 'Mohon isi role untuk akun siswa',
                    'numeric' => 'Mohon pilih role yang tersedia untuk akun siswa',
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/tambah-data-siswa')->withInput();
        }

        $password_default = '123456';
        $password_default_hash = $this->usersModel->hashPassword($password_default);

        /*
        * Mengambil cara aktivasi yang dipilih
        */
        $caraAktivasi = $this->request->getPost('aktivasi');
        if ($caraAktivasi != 2) {
            /*
            * Jika aktivasi manual, active 0 dan buatkan activate_hash
            */
            $active = 0;
            $activate_hash = bin2hex(random_bytes(16));
        } else {
            /*
            * Jika aktivasi otomatis, active 1 dan tidak perlu buatkan activate_hash
            */
            $active = 1;
            $activate_hash = null;
        }

        $this->siswaModel->save([
            'nisn' => $this->request->getVar('nisn_baru'),
            'nama' => $this->request->getVar('nama'),
            'jenis_kelamin' => $this->request->getVar('jenis_kelamin'),
            'alamat' => $this->request->getVar('alamat'),
            'no_handphone' => $this->request->getVar('no_handphone'),
            'id_jurusan' => $this->request->getVar('jurusan'),
            'id_lokasi_presensi' => $this->request->getVar('lokasi_presensi'),
            'foto' => $this->foto_default,
        ]);

        // Mendapatkan ID terakhir dari model siswa
        $id_siswa = $this->siswaModel->insertID();

        $email = $this->request->getVar('email');
        $username =  $this->request->getVar('username');

        $this->usersModel->save([
            'id_siswa' => $id_siswa,
            'email' => $email,
            'username' => $username,
            'password_hash' => $password_default_hash,
            'active' => $active,
            'activate_hash' => $activate_hash,
        ]);

        // Mendapatkan ID terakhir dari model users
        $user_id = $this->usersModel->insertID();

        $this->usersRoleModel->save([
            'group_id' => $this->request->getVar('role'),
            'user_id' => $user_id,
        ]);

        // Jika memilih cara aktivasi Melalui Email, kirim langsung Activation Email
        $this->auth->resendActivateAccount($this->request->getPost('email'));

        session()->setFlashdata('berhasil', 'Data siswa berhasil ditambahkan');
        return redirect()->to('/data-siswa');
    }

    public function edit($username): string
    {
        $data_siswa = $this->siswaModel->getSiswa($username)['siswa'];

        if (empty($data_siswa)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data User ' . $username . ' Tidak Ditemukan');
        }

        $data = [
            'title' => 'Edit Data User ' . $data_siswa->nama,
            'user_profile' => $this->usersModel->getUserInfo(user_id()),
            'data_siswa' => $data_siswa,
            'jurusan' => $this->jurusanModel->getJurusan()['jurusan'],
            'role' => $this->roleModel->findAll(),
            'lokasi' => $this->lokasiModel->get()->getResultArray(),
        ];

        return view('data_siswa/edit', $data);
    }

    public function update()
    {
        $username_db = $this->request->getVar('username_db');
        $data_siswa_db = $this->siswaModel->getSiswa($username_db)['siswa'];
        $email_db = $data_siswa_db->email;

        $email_input = $this->request->getVar('email');
        if ($email_db == $email_input) {
            $rules_email = 'required|valid_email';
        } else {
            $rules_email = 'required|valid_email|is_unique[users.email]';
        }

        $username_input = $this->request->getVar('username');
        if ($username_db == $username_input) {
            $rules_username = 'required|alpha_numeric|min_length[5]|max_length[30]';
        } else {
            $rules_username = 'required|alpha_numeric|min_length[5]|max_length[30]|is_unique[users.username]';
        }

        $rules = [
            'nama' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Mohon isi nama siswa',
                ]
            ],
            'jenis_kelamin' => [
                'rules' => 'required|in_list[Perempuan,Laki-laki]',
                'errors' => [
                    'required' => 'Mohon isi jenis kelamin siswa',
                    'in_list' => 'Mohon pilih jenis kelamin yang tersedia',
                ]
            ],
            'alamat' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Mohon isi alamat domisili siswa',
                ]
            ],
            'no_handphone' => [
                'rules' => 'required|regex_match[/^(?:\+62|62|0)(?:\d{8,15})$/]',
                'errors' => [
                    'required' => 'Mohon isi nomor telepon siswa',
                    'regex_match' => 'Mohon isi nomor telepon dengan 8-15 digit',
                ]
            ],
            'jurusan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Mohon isi jurusan siswa',
                ]
            ],
            'email' => [
                'rules' => $rules_email,
                'errors' => [
                    'required' => 'Mohon isi alamat email siswa',
                    'valid_email' => 'Mohon isi alamat email yang valid',
                    'is_unique' => 'Alamat email sudah terdaftar',
                ]
            ],
            'lokasi_presensi' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Mohon isi lokasi untuk presensi siswa',
                ]
            ],
            'username' => [
                'rules' => $rules_username,
                'errors' => [
                    'required' => 'Mohon isi username untuk akun siswa',
                    'is_unique' => 'Username sudah terdaftar',
                    'min_length' => 'Username harus terdiri dari 5-30 karakter',
                    'max_length' => 'Username harus terdiri dari 5-30 karakter'
                ],
            ],
            'role' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Mohon isi role untuk akun siswa',
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/data-siswa/edit/' . $username_db)->withInput();
        }

        $this->siswaModel->save([
            'id' => $this->request->getVar('id'),
            'nisn' => $this->request->getVar('nisn'),
            'nama' => $this->request->getVar('nama'),
            'jenis_kelamin' => $this->request->getVar('jenis_kelamin'),
            'alamat' => $this->request->getVar('alamat'),
            'no_handphone' => $this->request->getVar('no_handphone'),
            'id_jurusan' => $this->request->getVar('jurusan'),
            'id_lokasi_presensi' => $this->request->getVar('lokasi_presensi'),
        ]);

        $id_siswa = $this->request->getVar('id_siswa');
        $email = $this->request->getVar('email');
        $username =  $this->request->getVar('username');
        $id_user = $this->request->getVar('id_user');

        $this->usersModel->save([
            'id' => $id_user,
            'id_siswa' => $id_siswa,
            'email' => $email,
            'username' => $username,
        ]);

        $role = $this->request->getVar('role');
        $role_db = $this->request->getVar('role_db');

        if ($role !== $role_db) {
            // Mendapatkan instance model Group milik myth/auth
            $groupModel = new \Myth\Auth\Models\GroupModel();

            $groupModel->addUserToGroup($id_user, (int)$role);
            $groupModel->removeUserFromGroup($id_user, (int)$role_db);
        }

        session()->setFlashdata('berhasil', 'Data siswa ' . $data_siswa_db->nama . ' berhasil diedit');
        return redirect()->to('/data-siswa');
    }

    public function hapusFoto($username)
    {
        $siswa_db = $this->siswaModel->getSiswa($username)['siswa'];
        $foto_db = $siswa_db->foto;

        if ($foto_db !== $this->foto_default) {
            $this->siswaModel->save([
                'id' => $siswa_db->id,
                'foto' => $this->foto_default,
            ]);

            unlink('assets/img/user_profile/' . $foto_db);
        }

        session()->setFlashdata('berhasil', 'Foto siswa ' . $siswa_db->nama . ' berhasil dihapus');
        return redirect()->to(base_url('/data-siswa/edit/' . $username));
    }

    public function delete($id)
    {
        $this->siswaModel->delete($id);

        session()->setFlashdata('berhasil', 'Data User Berhasil Dihapus');
        return redirect()->to('/data-siswa');
    }
}
