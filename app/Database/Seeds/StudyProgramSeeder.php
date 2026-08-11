<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class StudyProgramSeeder extends Seeder
{
    public function run()
    {
        $fti = $this->db->table('faculties')->where('kode', 'FTI')->get()->getRowArray();
        $fe  = $this->db->table('faculties')->where('kode', 'FE')->get()->getRowArray();

        if ($fti === null || $fe === null) {
            return;
        }

        $data = [
            [
                'faculty_id' => $fti['id'],
                'kode'       => 'TI',
                'nama'       => 'Teknik Informatika',
                'jenjang'    => 'S1',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'faculty_id' => $fti['id'],
                'kode'       => 'SI',
                'nama'       => 'Sistem Informasi',
                'jenjang'    => 'S1',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'faculty_id' => $fe['id'],
                'kode'       => 'MN',
                'nama'       => 'Manajemen',
                'jenjang'    => 'S1',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('study_programs')->insertBatch($data);
    }
}
