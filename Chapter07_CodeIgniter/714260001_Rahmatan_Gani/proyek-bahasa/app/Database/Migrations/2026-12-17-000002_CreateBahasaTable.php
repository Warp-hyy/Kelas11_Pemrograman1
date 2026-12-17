<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBahasaTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'nama'      => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => false],
            'level'     => ['type' => 'INT', 'constraint' => 15, 'null' => false],
            'keterangan' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => false],
            'urutan'    => ['type' => 'INT', 'constraint' => 50, 'null' => false],
        ]);
        $this->forge->addPrimaryKey('nama');
        $this->forge->createTable('bahasa');
    }

    public function down()
    {
        $this->forge->dropTable('bahasa');
    }
}