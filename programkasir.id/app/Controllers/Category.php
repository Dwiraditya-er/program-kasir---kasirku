<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel; // Pastikan Model Produk dipanggil

class Category extends BaseController
{
    protected $categoryModel;
    protected $productModel; // Tambahkan properti ini

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
        $this->productModel  = new ProductModel(); // Load Model Produk di sini agar bisa dipakai semua fungsi
    }

    public function index()
    {
        // UPDATE QUERY: Hitung jumlah produk per kategori (LEFT JOIN)
        $data['categories'] = $this->categoryModel
            ->select('categories.*, COUNT(products.id) as product_count')
            ->join('products', 'products.category_id = categories.id', 'left')
            ->groupBy('categories.id')
            ->findAll();

        return view('categories/index', $data);
    }

    // --- API UNTUK MODAL LIHAT PRODUK ---
    public function getProducts($id)
    {
        // Tidak perlu new ProductModel() lagi karena sudah ada di construct
        $products = $this->productModel->where('category_id', $id)->findAll();
        return $this->response->setJSON($products);
    }

    public function create() { return view('categories/create'); }
    
    public function save() {
        if (!$this->validate(['name' => 'required'])) return redirect()->back()->withInput();
        $this->categoryModel->save(['name' => $this->request->getPost('name')]);
        return redirect()->to('/category')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit($id) {
        $data['category'] = $this->categoryModel->find($id);
        return view('categories/edit', $data);
    }

    public function update($id) {
        if (!$this->validate(['name' => 'required'])) return redirect()->back()->withInput();
        $this->categoryModel->update($id, ['name' => $this->request->getPost('name')]);
        return redirect()->to('/category')->with('success', 'Kategori berhasil diupdate!');
    }

    // --- FUNGSI DELETE YANG SUDAH DIAMANKAN ---
    public function delete($id) {
        
        // 1. Cek: Apakah ada produk yang memakai kategori ini?
        $jumlahProduk = $this->productModel->where('category_id', $id)->countAllResults();

        // 2. Jika ADA isinya (Jumlah > 0), TOLAK penghapusan
        if ($jumlahProduk > 0) {
            // Kirim pesan error (Flashdata 'error')
            return redirect()->to('/category')->with('error', "Tidak dapat dihapus! Terdapat $jumlahProduk produk di dalam kategori ini.");
        }

        // 3. Jika KOSONG (Jumlah == 0), LANJUT hapus
        $this->categoryModel->delete($id);
        return redirect()->to('/category')->with('success', 'Kategori berhasil dihapus!');
    }
}