<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFacultyColumnsToUsersTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'faculty_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'nim_nidn',
            ],
            'study_program_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'faculty_id',
            ],
            'is_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
                'after'      => 'study_program_id',
            ],
        ]);

        $this->forge->addForeignKey('faculty_id', 'faculties', 'id', 'SET NULL', 'CASCADE', 'users_faculty_id_fk');
        $this->forge->addForeignKey('study_program_id', 'study_programs', 'id', 'SET NULL', 'CASCADE', 'users_study_program_id_fk');
        $this->forge->processIndexes('users');
    }

    public function down()
    {
        $this->forge->dropForeignKey('users', 'users_faculty_id_fk');
        $this->forge->dropForeignKey('users', 'users_study_program_id_fk');
        $this->forge->dropColumn('users', ['faculty_id', 'study_program_id', 'is_active']);
    }
}
