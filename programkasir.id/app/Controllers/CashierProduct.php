<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\RestockRequestModel; // 1. Pastikan Model Baru dipanggil

class CashierProduct extends BaseController
{
    protected $productModel;
    protected $restockRequestModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        // Kita inisialisasi model request di dalam fungsi saja agar tidak error jika model belum dibuat
    }

    // ==========================================================
    // 1. MENU CEK HARGA (Fungsi Lama Anda, Tetap Disimpan)
    // ==========================================================
    public function index()
    {
        $data['products'] = $this->productModel
            ->select('products.*, categories.name as category_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->orderBy('name', 'ASC')
            ->findAll();

        return view('cashier_product/index', $data);
    }

    // ==========================================================
    // 2. FITUR BARU: MENU REQUEST RESTOCK (Stok Menipis)
    // ==========================================================
    public function lowStock()
    {
        $requestModel = new RestockRequestModel();

        // Ambil produk yang stoknya <= 10
        $products = $this->productModel->where('stock <=', 10)->findAll();

        // Cek apakah produk tersebut sudah pernah direquest (status pending)
        foreach ($products as &$p) {
            // Kita buat flag 'is_requested' true/false
            $p['is_requested'] = $requestModel->isPending($p['id']);
        }

        $data = [
            'title'    => 'Stok Menipis (Request)',
            'products' => $products
        ];

        // Arahkan ke View baru yang tadi kita buat untuk kasir
        return view('cashier/low_stock', $data);
    }

    // ==========================================================
    // 3. PROSES REQUEST (Saat Tombol "Minta Restock" Diklik)
    // ==========================================================
    public function requestRestock($productId)
    {
        $requestModel = new RestockRequestModel();

        // Validasi: Jangan biarkan request double untuk barang yang sama
        if ($requestModel->isPending($productId)) {
            return redirect()->back()->with('error', 'Barang ini sedang menunggu persetujuan Admin.');
        }

        // Simpan Request ke Database
        $requestModel->save([
            'product_id' => $productId,
            'user_id'    => session()->get('id'), // ID Kasir yang sedang login
            'status'     => 'pending' // Status awal pasti pending
        ]);

        return redirect()->back()->with('success', 'Permintaan restock berhasil dikirim ke Admin!');
    }
}