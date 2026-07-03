<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TransactionDetails extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'transaction_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'product_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'qty' => [ // Jumlah beli
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'price' => [ // Harga saat transaksi (PENTING: jaga-jaga kalau harga produk induk berubah besok)
                'type'       => 'DECIMAL',
                'constraint' => '15,0',
            ],
            'subtotal' => [ // qty * price
                'type'       => 'DECIMAL',
                'constraint' => '15,0',
            ],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('transaction_id', 'transactions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('product_id', 'products', 'id', 'RESTRICT', 'CASCADE');
        
        $this->forge->createTable('transaction_details');
    }

    public function down()
    {
        $this->forge->dropTable('transaction_details');
    }
}