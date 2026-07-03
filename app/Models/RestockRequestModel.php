<?php

namespace App\Models;

use CodeIgniter\Model;

class RestockRequestModel extends Model
{
    protected $table            = 'restock_requests';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['product_id', 'user_id', 'status'];
    protected $useTimestamps    = true;

    // Helper untuk cek apakah produk ini sedang direquest (pending)
    public function isPending($productId)
    {
        return $this->where('product_id', $productId)
                    ->where('status', 'pending')
                    ->countAllResults() > 0;
    }
}