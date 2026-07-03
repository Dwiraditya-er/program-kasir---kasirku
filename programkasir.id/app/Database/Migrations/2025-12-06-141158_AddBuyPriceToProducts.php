<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBuyPriceToProducts extends Migration
{
   public function up()
{
    $this->forge->addColumn('products', [
        'buy_price' => [
            'type'       => 'DECIMAL',
            'constraint' => '15,0',
            'default'    => 0,
            'after'      => 'name' // Taruh setelah nama
        ],
    ]);
}

public function down() { $this->forge->dropColumn('products', 'buy_price'); }
}
