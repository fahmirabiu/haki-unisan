<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama'       => 'Administrator HAKI',
                'email'      => 'admin@uig.ac.id',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'nim_nidn'   => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama'       => 'Dr. Ahmad Dosen',
                'email'      => 'dosen@uig.ac.id',
                'password'   => password_hash('dosen123', PASSWORD_DEFAULT),
                'role'       => 'dosen',
                'nim_nidn'   => '0123456789',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama'       => 'Budi Mahasiswa',
                'email'      => 'mahasiswa@uig.ac.id',
                'password'   => password_hash('mhs123', PASSWORD_DEFAULT),
                'role'       => 'mahasiswa',
                'nim_nidn'   => '20210001',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('users')->insertBatch($data);
    }
}
