<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddInventorySubmissionStatuses extends Migration
{
    public function up()
    {
        $this->db->query("ALTER TABLE submissions MODIFY status ENUM(
            'draft',
            'diajukan',
            'review_dosen',
            'review_admin',
            'revisi',
            'disetujui',
            'terdaftar_djki',
            'sertifikat_terbit',
            'ditolak'
        ) NOT NULL DEFAULT 'draft'");
    }

    public function down()
    {
        $this->db->query("ALTER TABLE submissions MODIFY status ENUM(
            'draft',
            'diajukan',
            'review_dosen',
            'review_admin',
            'revisi',
            'disetujui',
            'ditolak'
        ) NOT NULL DEFAULT 'draft'");
    }
}
