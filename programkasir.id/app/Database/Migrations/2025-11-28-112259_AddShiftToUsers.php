<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddShiftToUsers extends Migration
{
    public function up()
    {
        $fields = [
            'shift_start' => [
                'type' => 'TIME',
                'null' => true,
                'after' => 'role'
            ],
            'shift_end' => [
                'type' => 'TIME',
                'null' => true,
                'after' => 'shift_start'
            ],
        ];
        $this->forge->addColumn('users', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('users', ['shift_start', 'shift_end']);
    }
}