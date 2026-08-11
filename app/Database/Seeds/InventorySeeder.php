<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InventorySeeder extends Seeder
{
    public function run()
    {
        if ($this->db->table('inventories')->countAllResults() > 0) {
            return;
        }

        $fti = $this->db->table('faculties')->where('kode', 'FTI')->get()->getRowArray();
        $fe  = $this->db->table('faculties')->where('kode', 'FE')->get()->getRowArray();
        $ti  = $this->db->table('study_programs')->where('kode', 'TI')->get()->getRowArray();

        $now = date('Y-m-d H:i:s');
        $rows = [
            [
                'submission_id'      => null,
                'certificate_number' => 'IDM000123456',
                'title'              => 'Sistem Monitoring Kualitas Air Berbasis IoT',
                'type'               => 'paten',
                'owner_name'         => 'Budi Mahasiswa',
                'faculty_id'         => $fti['id'] ?? null,
                'study_program_id'   => $ti['id'] ?? null,
                'issue_date'         => '2025-03-15',
                'expired_date'       => '2045-03-15',
                'status'             => 'aktif',
                'document_path'      => '2025/fakultas-teknologi-informasi/paten/',
                'created_at'         => $now,
                'updated_at'         => $now,
            ],
            [
                'submission_id'      => null,
                'certificate_number' => 'EC002345678',
                'title'              => 'Modul Pembelajaran Interaktif Matematika',
                'type'               => 'hak_cipta',
                'owner_name'         => 'Dr. Ahmad Dosen',
                'faculty_id'         => $fti['id'] ?? null,
                'study_program_id'   => $ti['id'] ?? null,
                'issue_date'         => '2024-11-20',
                'expired_date'       => null,
                'status'             => 'aktif',
                'document_path'      => '2024/fakultas-teknologi-informasi/hak-cipta/',
                'created_at'         => $now,
                'updated_at'         => $now,
            ],
            [
                'submission_id'      => null,
                'certificate_number' => 'J002987654',
                'title'              => 'Brand Kopi Nusantara UIG',
                'type'               => 'merek',
                'owner_name'         => 'Tim LPPM UIG',
                'faculty_id'         => $fe['id'] ?? null,
                'study_program_id'   => null,
                'issue_date'         => '2023-08-01',
                'expired_date'       => '2033-08-01',
                'status'             => 'aktif',
                'document_path'      => '2023/fakultas-ekonomi/merek/',
                'created_at'         => $now,
                'updated_at'         => $now,
            ],
        ];

        $this->db->table('inventories')->insertBatch($rows);
    }
}
