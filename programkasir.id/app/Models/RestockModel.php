<?php

namespace App\Models;

use CodeIgniter\Model;

class RestockModel extends Model
{
    protected $table            = 'product_restocks';
    protected $primaryKey       = 'id';
    
    // Pastikan 'nota_image' ada di sini
    protected $allowedFields    = ['product_id', 'supplier_id', 'qty', 'buy_price','date', 'nota_image'];
    
    protected $useTimestamps    = true;
}