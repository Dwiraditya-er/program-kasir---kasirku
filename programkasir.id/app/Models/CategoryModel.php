<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table            = 'categories';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['name']; // Hanya kolom nama yang diisi manual
    protected $useTimestamps    = true;
}