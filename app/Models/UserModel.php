<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    
    // Kolom yang boleh diisi oleh sistem
    protected $allowedFields    = [
        'email', 
        'password', 
        'fullname', 
        'role',
        'shift_start', // <-- BARU
        'shift_end'    // <-- BARU
    ];

    // Mengaktifkan fitur created_at dan updated_at otomatis
    protected $useTimestamps    = true;
}