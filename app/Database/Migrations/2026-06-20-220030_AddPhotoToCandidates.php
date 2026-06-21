<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPhotoToCandidates extends Migration
{
    public function up()
    {
        $this->forge->addColumn('candidates', [
            'photo' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
                'after'      => 'mission',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('candidates', 'photo');
    }
}
