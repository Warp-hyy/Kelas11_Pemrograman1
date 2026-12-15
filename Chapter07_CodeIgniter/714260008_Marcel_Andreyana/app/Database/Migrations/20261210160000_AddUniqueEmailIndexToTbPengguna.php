<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUniqueEmailIndexToTbPengguna extends Migration
{
    public function up(): void
    {
        $this->forge->addUniqueKey('email', 'tb_pengguna_email_unique');
        $this->forge->processIndexes('tb_pengguna');
    }

    public function down(): void
    {
        $this->forge->dropKey('tb_pengguna', 'tb_pengguna_email_unique');
    }
}
