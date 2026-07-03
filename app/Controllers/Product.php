<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\SupplierModel;
use App\Models\RestockRequestModel; // Tambahkan ini agar tidak error di fungsi lowStock

class Product extends BaseController
{
    protected $productModel;
    protected $categoryModel;
    protected $supplierModel;

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->supplierModel = new SupplierModel();
    }

    public function index()
    {
        $data['products'] = $this->productModel
            ->select('products.*, categories.name as category_name, suppliers.name as supplier_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->join('suppliers', 'suppliers.id = products.supplier_id', 'left')
            ->orderBy('products.id', 'DESC')
            ->findAll();

        return view('products/index', $data);
    }

    /**
     * Fitur Barang Kadaluarsa
     * Penjelasan: Mengambil barang yang tanggal expired-nya <= Hari Ini
     * dan memfilter tanggal error '0000-00-00'
     */
    public function expired()
    {
        $today = date('Y-m-d');

        $data = [
            'title' => 'Barang Kadaluarsa',
            'expired_products' => $this->productModel
                ->select('products.*, categories.name as category_name, suppliers.name as supplier_name')
                ->join('categories', 'categories.id = products.category_id', 'left')
                ->join('suppliers', 'suppliers.id = products.supplier_id', 'left')
                
                // 1. FILTER UTAMA: Tanggal expired sudah lewat atau hari ini
                ->where('products.expired_date <=', $today)
                
                // 2. FILTER NULL: Pastikan bukan barang non-makanan
                ->where('products.expired_date IS NOT NULL', null, false)
                
                // 3. [PENTING] FILTER INVALID DATE (Strict Mode Safe)
                // Menghindari error "Incorrect DATE value: '0000-00-00'"
                ->where('products.expired_date >', '1980-01-01')
                
                // 4. OPSI STOK:
                // Baris ini dimatikan (comment) agar barang stok 0 tetap muncul sebagai riwayat
                // ->where('products.stock >', 0)
                
                ->orderBy('products.expired_date', 'ASC')
                ->findAll()
        ];

        return view('products/expired', $data);
    }
    
    public function create()
    {
        $data = [
            'categories' => $this->categoryModel->findAll(),
            'suppliers'  => $this->supplierModel->findAll()
        ];
        return view('products/create', $data);
    }

    public function save()
    {
        // 1. VALIDASI INPUT
        if (!$this->validate([
            'name'         => 'required',
            'buy_price'    => 'required|numeric',
            'price'        => 'required|numeric',
            'category_id'  => [
                'rules'  => 'required',
                'errors' => ['required' => 'Kategori produk wajib dipilih!']
            ],
            'supplier_id'  => [
                'rules'  => 'required',
                'errors' => ['required' => 'Supplier wajib dipilih!']
            ],
            'expired_date' => 'permit_empty|valid_date',
            'image'        => 'is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]|max_size[image,2048]'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Gagal! Pastikan data diisi dengan benar.');
        }

        // 2. Upload Gambar
        $fileImage = $this->request->getFile('image');
        $namaImage = 'default.png';

        if ($fileImage->isValid() && ! $fileImage->hasMoved()) {
            $namaImage = $fileImage->getRandomName();
            $fileImage->move('uploads/products', $namaImage);
        }

        // Cek Tanggal Expired (Handle Kosong agar jadi NULL)
        $dateInput = $this->request->getPost('expired_date');
        $finalDate = empty($dateInput) ? null : $dateInput;

        // 3. Simpan Data
        $this->productModel->save([
            'barcode'      => $this->request->getPost('barcode'),
            'name'         => $this->request->getPost('name'),
            'category_id'  => $this->request->getPost('category_id'),
            'supplier_id'  => $this->request->getPost('supplier_id'),
            'buy_price'    => $this->request->getPost('buy_price'),
            'price'        => $this->request->getPost('price'),
            'stock'        => $this->request->getPost('stock'),
            'expired_date' => $finalDate,
            'image'        => $namaImage
        ]);

        return redirect()->to('/product')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $product = $this->productModel->find($id);

        if (!$product) {
            return redirect()->to('/product')->with('error', 'Produk tidak ditemukan.');
        }

        $data = [
            'product'    => $product,
            'categories' => $this->categoryModel->findAll(),
            'suppliers'  => $this->supplierModel->findAll()
        ];

        return view('products/edit', $data);
    }

    public function update($id)
    {
        // 1. VALIDASI UPDATE
        if (!$this->validate([
            'name'         => 'required',
            'buy_price'    => 'required|numeric',
            'price'        => 'required|numeric',
            'category_id'  => 'required',
            'supplier_id'  => 'required',
            'expired_date' => 'permit_empty|valid_date'
        ])) {
            return redirect()->back()->withInput()->with('error', 'Gagal Update! Cek kembali isian form.');
        }

        $dateInput = $this->request->getPost('expired_date');
        $finalDate = empty($dateInput) ? null : $dateInput;

        $data = [
            'name'         => $this->request->getPost('name'),
            'category_id'  => $this->request->getPost('category_id'),
            'supplier_id'  => $this->request->getPost('supplier_id'),
            'buy_price'    => $this->request->getPost('buy_price'),
            'price'        => $this->request->getPost('price'),
            'expired_date' => $finalDate,
        ];

        // Cek Ganti Gambar
        $fileImage = $this->request->getFile('image');
        if ($fileImage && $fileImage->isValid() && ! $fileImage->hasMoved()) {
            $namaImage = $fileImage->getRandomName();
            $fileImage->move('uploads/products', $namaImage);
            $data['image'] = $namaImage;
        }

        $this->productModel->update($id, $data);
        return redirect()->to('/product')->with('success', 'Data produk diperbarui!');
    }

    public function delete($id)
    {
        $this->productModel->delete($id);
        return redirect()->to('/product')->with('success', 'Produk berhasil dihapus!');
    }

    /**
     * Fitur Stok Menipis (Low Stock)
     * Mengambil produk dengan stok <= 10 dan list request dari kasir
     */
    public function lowStock()
    {
        // Panggil Model Request Restock (Pastikan sudah di-USE di atas)
        $requestModel = new RestockRequestModel();
        
        // 1. Ambil Request Pending (Dari Kasir)
        $data['requests'] = $requestModel
            ->select('restock_requests.*, products.name as product_name, products.stock as current_stock, users.fullname as cashier_name')
            ->join('products', 'products.id = restock_requests.product_id')
            ->join('users', 'users.id = restock_requests.user_id')
            ->where('restock_requests.status', 'pending')
            ->orderBy('restock_requests.created_at', 'ASC')
            ->findAll();

        // 2. Ambil Barang Stok Menipis (<= 10)
        $data['products'] = $this->productModel
            ->select('products.*, categories.name as category_name, suppliers.name as supplier_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->join('suppliers', 'suppliers.id = products.supplier_id', 'left')
            ->where('stock <=', 10)
            ->orderBy('stock', 'ASC')
            ->findAll();

        return view('products/low_stock', $data);
    }
}