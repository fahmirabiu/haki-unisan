<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class FacultySeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'kode'       => 'FTI',
                'nama'       => 'Fakultas Teknologi Informasi',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'kode'       => 'FE',
                'nama'       => 'Fakultas Ekonomi',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'kode'       => 'FKIP',
                'nama'       => 'Fakultas Keguruan dan Ilmu Pendidikan',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('faculties')->insertBatch($data);
    }
}
