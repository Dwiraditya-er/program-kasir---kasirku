<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddImageToProducts extends Migration
{
    public function up()
    {
        $this->forge->addColumn('products', [
            'image' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'default'    => 'default.png', // Gambar bawaan jika tidak upload
                'after'      => 'name'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('products', 'image');
    }
}