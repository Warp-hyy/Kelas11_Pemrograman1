<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPriceAndCategoryToGoods extends Migration
{
    public function up(): void
    {
        $fields = [];

        if (! $this->db->fieldExists('harga', 'logistik')) {
            $fields['harga'] = [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => 0,
            ];
        }

        if (! $this->db->fieldExists('kategori', 'logistik')) {
            $fields['kategori'] = [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'default'    => 'Umum',
            ];
        }

        if ($fields !== []) {
            $this->forge->addColumn('logistik', $fields);
        }
    }

    public function down(): void
    {
        $columns = [];

        if ($this->db->fieldExists('harga', 'logistik')) {
            $columns[] = 'harga';
        }

        if ($this->db->fieldExists('kategori', 'logistik')) {
            $columns[] = 'kategori';
        }

        if ($columns !== []) {
            $this->forge->dropColumn('logistik', $columns);
        }
    }
}
