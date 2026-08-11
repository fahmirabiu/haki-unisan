<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInventoriesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'submission_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'certificate_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 80,
                'unique'     => true,
            ],
            'title' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'type' => [
                'type'       => 'ENUM',
                'constraint' => ['hak_cipta', 'paten', 'merek', 'desain_industri', 'rahasia_dagang'],
            ],
            'owner_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'faculty_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'study_program_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'issue_date' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'expired_date' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'certificate_file' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'application_letter_file' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'registration_proof_file' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'supporting_files' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'document_path' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'document_link' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['aktif', 'akan_kadaluarsa', 'kadaluarsa', 'arsip'],
                'default'    => 'aktif',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('faculty_id');
        $this->forge->addKey('study_program_id');
        $this->forge->addKey('issue_date');
        $this->forge->addKey('type');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('submission_id', 'submissions', 'id', 'SET NULL', 'CASCADE', 'inventories_submission_id_fk');
        $this->forge->addForeignKey('faculty_id', 'faculties', 'id', 'SET NULL', 'CASCADE', 'inventories_faculty_id_fk');
        $this->forge->addForeignKey('study_program_id', 'study_programs', 'id', 'SET NULL', 'CASCADE', 'inventories_study_program_id_fk');
        $this->forge->createTable('inventories');
    }

    public function down()
    {
        $this->forge->dropTable('inventories', true);
    }
}
