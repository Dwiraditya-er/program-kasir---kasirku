<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class Product extends ResourceController
{
    // Pastikan nama model ini sesuai dengan model produk yang kamu pakai di CI4!
    protected $modelName = 'App\Models\ProductModel'; 
    protected $format    = 'json';

    public function index()
    {
        // Mengambil semua produk yang stoknya masih ada
        $products = $this->model->where('stock >', 0)->findAll();

        if ($products) {
            return $this->respond([
                'status'  => 200,
                'message' => 'Data produk berhasil dimuat',
                'data'    => $products
            ]);
        }

        return $this->respond([
            'status'  => 404,
            'message' => 'Tidak ada produk yang tersedia',
            'data'    => []
        ], 404);
    }
}