<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class JurusanSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'jurusan' => 'Informatika',
                'slug'    => 'informatika',
            ],
            [
                'jurusan' => 'Teknik Komputer dan Jaringan',
                'slug'    => 'teknik-komputer-dan-jaringan',
            ],
            [
                'jurusan' => 'Rekayasa Perangkat Lunak',
                'slug'    => 'rekayasa-perangkat-lunak',
            ],
        ];

        // Simple Queries
        // $this->db->query('INSERT INTO jurusan (jurusan, slug) VALUES(:jurusan:, :slug:)', $data);

        // Using Query Builder
        // $this->db->table('jurusan')->insert($data);
        $this->db->table('jurusan')->insertBatch($data);
    }
}
