<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddImagePathToSubmissionsTable extends Migration
{
    public function up()
    {
        $this->forge->addColumn('submissions', [
            'image_path' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'file_path',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('submissions', 'image_path');
    }
}
