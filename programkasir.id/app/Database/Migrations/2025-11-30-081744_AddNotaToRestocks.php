<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNotaToRestocks extends Migration
{
    public function up()
    {
        $this->forge->addColumn('product_restocks', [
            'nota_image' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true, // Boleh kosong jika tidak ada nota
                'after'      => 'date'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('product_restocks', 'nota_image');
    }
}