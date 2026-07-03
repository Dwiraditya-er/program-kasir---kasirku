<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Shifts extends Migration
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
            'name' => [ // Contoh: "Shift Pagi"
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'start_time' => [ // Contoh: 08:00:00
                'type' => 'TIME',
            ],
            'end_time' => [ // Contoh: 16:00:00
                'type' => 'TIME',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('shifts');

        // Data Default
        $data = [
            ['name' => 'Shift Pagi', 'start_time' => '08:00:00', 'end_time' => '16:00:00'],
            ['name' => 'Shift Sore', 'start_time' => '16:00:00', 'end_time' => '22:00:00'],
        ];
        $this->db->table('shifts')->insertBatch($data);
    }

    public function down()
    {
        $this->forge->dropTable('shifts');
    }
}