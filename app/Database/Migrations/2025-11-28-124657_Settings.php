<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Settings extends Migration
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
            'key' => [ // Contoh: 'store_name', 'store_address'
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'unique'     => true,
            ],
            'value' => [ // Isi datanya
                'type' => 'TEXT',
                'null' => true,
            ],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->createTable('settings');

        // Insert Data Default Langsung (Biar gak kosong)
        $data = [
            ['key' => 'store_name', 'value' => 'TOKO MAJU JAYA'],
            ['key' => 'store_address', 'value' => 'Jl. Merdeka No. 45, Jakarta'],
            ['key' => 'store_phone', 'value' => '0812-9999-8888'],
        ];
        $this->db->table('settings')->insertBatch($data);
    }

    public function down()
    {
        $this->forge->dropTable('settings');
    }
}