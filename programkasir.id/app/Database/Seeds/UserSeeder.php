<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'email'    => 'admin@gmail.com',  // Pastikan ini email
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'fullname' => 'Administrator Utama',
                'role'     => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'email'    => 'kasir@gmail.com',  // Pastikan ini email
                'password' => password_hash('kasir123', PASSWORD_DEFAULT),
                'fullname' => 'Budi Kasir',
                'role'     => 'kasir',
                'created_at' => date('Y-m-d H:i:s'),
            ]
        ];

        // Masukkan ke tabel users
        $this->db->table('users')->insertBatch($data);
    }
}