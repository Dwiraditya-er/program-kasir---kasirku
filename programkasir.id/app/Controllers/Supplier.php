<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SupplierModel;
use App\Models\ProductModel; // 1. Load Model Produk

class Supplier extends BaseController
{
    protected $supplierModel;
    protected $productModel; // 2. Siapkan properti

    public function __construct()
    {
        $this->supplierModel = new SupplierModel();
        $this->productModel  = new ProductModel(); // 3. Inisialisasi Model Produk
    }

    public function index()
    {
        // Tips: Kita bisa sekalian hitung jumlah produk per supplier (Opsional, biar keren di tabel)
        // Kalau mau simpel pakai findAll() biasa juga boleh.
        $data['suppliers'] = $this->supplierModel->findAll();
        
        return view('suppliers/index', $data);
    }

    public function create()
    {
        return view('suppliers/create');
    }

    public function save()
    {
        if (!$this->validate([
            'name'    => 'required',
            // Sebaiknya phone & address divalidasi juga biar data lengkap
            'phone'   => 'required',
            'address' => 'required' 
        ])) {
            return redirect()->to('/supplier/create')->withInput()->with('error', 'Mohon lengkapi nama, telepon, dan alamat.');
        }

        $this->supplierModel->save([
            'name'    => $this->request->getPost('name'),
            'phone'   => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
        ]);

        return redirect()->to('/supplier')->with('success', 'Supplier berhasil ditambahkan');
    }

    public function edit($id)
    {
        $data['supplier'] = $this->supplierModel->find($id);
        return view('suppliers/edit', $data);
    }

    public function update($id)
    {
        if (!$this->validate([
            'name'    => 'required',
            'phone'   => 'required',
            'address' => 'required'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Mohon lengkapi data.');
        }

        $this->supplierModel->update($id, [
            'name'    => $this->request->getPost('name'),
            'phone'   => $this->request->getPost('phone'),
            'address' => $this->request->getPost('address'),
        ]);

        return redirect()->to('/supplier')->with('success', 'Data supplier berhasil diperbarui!');
    }

    // --- FITUR HAPUS DENGAN PROTEKSI ---
    public function delete($id)
    {
        // 1. CEK KEAMANAN: Hitung jumlah produk yang punya supplier ini
        $jumlahProduk = $this->productModel->where('supplier_id', $id)->countAllResults();

        // 2. JIKA ADA PRODUK: Batalkan penghapusan
        if ($jumlahProduk > 0) {
            // Kembalikan ke halaman index dengan pesan Error (Merah)
            return redirect()->to('/supplier')->with('error', "Tidak dapat dihapus! Supplier ini masih menyuplai $jumlahProduk produk.");
        }

        // 3. JIKA AMAN: Lakukan penghapusan
        $this->supplierModel->delete($id);
        return redirect()->to('/supplier')->with('success', 'Data supplier berhasil dihapus!');
    }
}