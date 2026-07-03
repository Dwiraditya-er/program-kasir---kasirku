<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPriceToRestocks extends Migration
{
    public function up()
    {
        $this->forge->addColumn('product_restocks', [
            'buy_price' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,0',
                'default'    => 0,
                'after'      => 'qty'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('product_restocks', 'buy_price');
    }
}