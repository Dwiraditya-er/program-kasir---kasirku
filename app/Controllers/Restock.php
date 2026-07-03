<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\SupplierModel;
use App\Models\RestockModel;
use App\Models\CategoryModel; 
use App\Models\RestockRequestModel;

class Restock extends BaseController
{
    protected $productModel;
    protected $supplierModel;
    protected $restockModel;
    protected $categoryModel;
    protected $restockRequestModel;

    public function __construct()
    {
        $this->productModel        = new ProductModel();
        $this->supplierModel       = new SupplierModel();
        $this->restockModel        = new RestockModel();
        $this->categoryModel       = new CategoryModel();
        $this->restockRequestModel = new RestockRequestModel();
    }

    public function index()
    {
        $startDate = $this->request->getGet('start_date');
        $endDate   = $this->request->getGet('end_date');

        // Subquery Total QTY
        $subQueryQty = '(SELECT SUM(sq.qty) 
                        FROM product_restocks as sq 
                        WHERE sq.product_id = product_restocks.product_id 
                        AND sq.id <= product_restocks.id) as total_cumulative';

        // Subquery Frekuensi
        $subQueryFreq = '(SELECT COUNT(sq.id) 
                         FROM product_restocks as sq 
                         WHERE sq.product_id = product_restocks.product_id 
                         AND sq.id <= product_restocks.id) as restock_frequency';

        $builder = $this->restockModel
            ->select('product_restocks.*, products.name as product_name, suppliers.name as supplier_name, product_restocks.buy_price')
            ->select($subQueryQty)
            ->select($subQueryFreq)
            ->join('products', 'products.id = product_restocks.product_id', 'left')
            ->join('suppliers', 'suppliers.id = product_restocks.supplier_id', 'left')
            ->orderBy('product_restocks.date', 'DESC')
            ->orderBy('product_restocks.id', 'DESC');

        if (!empty($startDate)) {
            $builder->where('product_restocks.date >=', $startDate);
        }

        if (!empty($endDate)) {
            $builder->where('product_restocks.date <=', $endDate);
        }

        $data['restocks'] = $builder->findAll();

        // Data Ringkasan (Top Restock)
        $data['summary'] = $this->restockModel
            ->select('products.name as product_name, COUNT(product_restocks.id) as frekuensi, SUM(product_restocks.qty) as total_qty')
            ->join('products', 'products.id = product_restocks.product_id', 'left')
            ->groupBy('product_restocks.product_id')
            ->orderBy('frekuensi', 'DESC')
            ->limit(4)
            ->findAll();

        $data['startDate'] = $startDate;
        $data['endDate']   = $endDate;

        return view('restock/index', $data);
    }

    public function requests()
    {
        $data['requests'] = $this->restockRequestModel
            ->select('restock_requests.*, products.name as product_name, products.stock as current_stock, users.fullname as cashier_name')
            ->join('products', 'products.id = restock_requests.product_id')
            ->join('users', 'users.id = restock_requests.user_id')
            ->where('restock_requests.status', 'pending')
            ->orderBy('restock_requests.created_at', 'ASC')
            ->findAll();

        return view('restock/requests', $data);
    }

    public function approve()
    {
        $requestId = $this->request->getPost('request_id');
        $productId = $this->request->getPost('product_id');
        $qtyAdded  = $this->request->getPost('quantity');

        if (!$qtyAdded || $qtyAdded < 1) {
            return redirect()->back()->with('error', 'Jumlah restock minimal 1.');
        }

        // Panggil database secara lokal agar tidak error
        $db = \Config\Database::connect();
        $db->transStart();

        $product = $this->productModel->find($productId);
        if($product) {
            $newStock = $product['stock'] + $qtyAdded;
            $this->productModel->update($productId, ['stock' => $newStock]);
        }

        $this->restockModel->save([
            'product_id'  => $productId,
            'supplier_id' => null,
            'qty'         => $qtyAdded,
            'buy_price'   => $product['buy_price'],
            'date'        => date('Y-m-d'),
            'nota_image'  => 'approval_system.jpg'
        ]);

        $this->restockRequestModel->update($requestId, [
            'status'     => 'completed',
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        $db->transComplete();

        return redirect()->back()->with('success', "Sukses! Stok bertambah $qtyAdded unit.");
    }

    public function create($productId = null)
    {
        $data = [
            'products'    => $this->productModel->findAll(),
            'suppliers'   => $this->supplierModel->findAll(),
            'categories'  => $this->categoryModel->findAll(),
            'preselected' => null
        ];

        if ($productId) {
            $product = $this->productModel->find($productId);
            if ($product) {
                $data['preselected'] = $product;
            }
        }
        return view('restock/create', $data);
    }

    public function save()
    {
        // 1. Validasi Input
        if (!$this->validate([
            'qty'          => 'required',
            'buy_price'    => 'required',
            'sell_price'   => 'required',
            'expired_date' => 'permit_empty|valid_date', // Validasi tanggal
            'nota' => [
                'rules'  => 'uploaded[nota]|is_image[nota]|mime_in[nota,image/jpg,image/jpeg,image/png]|max_size[nota,5120]',
                'errors' => [
                    'uploaded' => 'Foto nota wajib diupload.',
                    'is_image' => 'File harus berupa gambar.',
                    'max_size' => 'Ukuran foto maksimal 5MB.'
                ]
            ]
        ])) {
            return redirect()->back()->withInput()->with('error', 'Data tidak lengkap / Format salah.');
        }

        // 2. Upload Nota
        $fileNota = $this->request->getFile('nota');
        $namaNota = $fileNota->getRandomName();
        $fileNota->move(FCPATH . 'uploads/nota', $namaNota);

        // Ambil Data Post
        $productId   = $this->request->getPost('product_id');
        $qty         = $this->request->getPost('qty');
        $buyPrice    = $this->request->getPost('buy_price');
        $sellPrice   = $this->request->getPost('sell_price');
        $expiredDate = $this->request->getPost('expired_date'); // Tangkap input expired

        // Panggil database secara lokal agar aman
        $db = \Config\Database::connect();
        $db->transStart();

        // A. Simpan History Restock
        $this->restockModel->save([
            'product_id'  => $productId,
            'supplier_id' => $this->request->getPost('supplier_id'),
            'qty'         => $qty,
            'buy_price'   => $buyPrice,
            'date'        => $this->request->getPost('date'),
            'nota_image'  => $namaNota
        ]);

        // B. Update Produk (Stok, Harga, DAN EXPIRED DATE)
        $product = $this->productModel->find($productId);
        
        if ($product) {
            $newStock = $product['stock'] + $qty;

            $updateData = [
                'stock'     => $newStock,
                'price'     => $sellPrice,
                'buy_price' => $buyPrice
            ];

            // [LOGIKA UPDATE EXPIRED]
            // Hanya update jika user mengisi tanggal di form restock
            if (!empty($expiredDate)) {
                $updateData['expired_date'] = $expiredDate;
            }

            $this->productModel->update($productId, $updateData);
        }

        // C. Selesaikan Request Kasir
        $pendingRequests = $this->restockRequestModel
            ->where('product_id', $productId)
            ->where('status', 'pending')
            ->findAll();

        if (!empty($pendingRequests)) {
            foreach ($pendingRequests as $req) {
                $this->restockRequestModel->update($req['id'], [
                    'status'     => 'completed',
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            }
        }

        $db->transComplete();

        if ($db->transStatus() === FALSE) {
            return redirect()->back()->with('error', 'Gagal menyimpan data` ke database.');
        }

        return redirect()->to('/restock')->with('success', 'Stok berhasil ditambahkan, Harga & Expired diperbarui!');
    }
}