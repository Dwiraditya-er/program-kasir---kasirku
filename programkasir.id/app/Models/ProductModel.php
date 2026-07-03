<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'products';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    
    // Kolom apa saja yang boleh diisi manual
    protected $allowedFields    = [
        'category_id', 'supplier_id',
        'barcode', 'name', 'image',
        'price','buy_price', 'stock',
        'expired_date'
    ];

    protected $useTimestamps = true; // Agar created_at & updated_at terisi otomatis
}