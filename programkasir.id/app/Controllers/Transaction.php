<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\TransactionModel;
use App\Models\TransactionDetailModel;

class Transaction extends BaseController
{
    protected $productModel;
    protected $transactionModel;
    protected $transactionDetailModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->transactionModel = new TransactionModel();
        $this->transactionDetailModel = new TransactionDetailModel();
    }

    public function index()
    {
        // Kita kirim data produk untuk ditampilkan di pencarian
        $data = [
            'products' => $this->productModel->findAll(),
            'cart'     => session()->get('cart') ?? [] // Ambil keranjang dari session
        ];
        return view('transaction/index', $data);
    }

   // --- API BARU: CEK BARCODE & KEMBALIKAN ID ---
    public function verify_barcode()
    {
        $barcode = $this->request->getPost('barcode');
        
        // Cari produk berdasarkan barcode yang persis sama
        $product = $this->productModel->where('barcode', $barcode)->first();

        if ($product) {
            // Cek Stok (Opsional)
            if ($product['stock'] <= 0) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Stok Habis!']);
            }

            // Kembalikan ID Produk agar JS bisa memproses
            return $this->response->setJSON([
                'status' => 'success', 
                'id'     => $product['id']
            ]);
        } else {
            return $this->response->setJSON(['status' => 'not_found']);
        }
    }

    // --- FUNGSI TAMBAH ITEM (DENGAN CEK STOK) ---
    public function add($productId)
    {
        $session = session();
        $cart = $session->get('cart') ?? [];
        
        // 1. Ambil Data Produk Terbaru dari Database
        $product = $this->productModel->find($productId);

        if (!$product) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Produk tidak ditemukan!']);
        }

        // 2. Hitung Jumlah yang Ingin Dibeli
        // Jika barang sudah ada di cart, ambil qty-nya. Jika belum, anggap 0.
        $currentQtyInCart = isset($cart[$productId]) ? $cart[$productId]['qty'] : 0;
        $newQty = $currentQtyInCart + 1;

        // 3. CEK STOK (Validasi Penting)
        if ($newQty > $product['stock']) {
            return $this->response->setJSON([
                'status' => 'error', 
                'message' => 'Stok tidak mencukupi! Sisa stok: ' . $product['stock']
            ]);
        }

        // 4. Masukkan ke Keranjang (Jika lolos validasi)
        if (isset($cart[$productId])) {
            $cart[$productId]['qty']++;
            $cart[$productId]['subtotal'] = $cart[$productId]['qty'] * $cart[$productId]['price'];
        } else {
            $cart[$productId] = [
                'id'       => $product['id'],
                'name'     => $product['name'],
                'price'    => $product['price'],
                'qty'      => 1,
                'subtotal' => $product['price']
            ];
        }

        $session->set('cart', $cart);
        
        return $this->response->setJSON(['status' => 'success', 'message' => 'Barang masuk keranjang']);
    }

    // --- UPDATE QUANTITY KERANJANG ---
   // --- FUNGSI UPDATE QTY (Dipanggil via AJAX) ---
    public function update_cart()
    {
        // 1. Ambil data dari request JavaScript
        // Catatan: Di JS variabelnya 'rowid', tapi isinya sebenarnya adalah Product ID
        $id  = $this->request->getPost('rowid'); 
        $qty = (int) $this->request->getPost('qty');

        // 2. Ambil keranjang saat ini
        $cart = session()->get('cart');

        // 3. Cek apakah ID produk tersebut ada di keranjang
        // Kita gunakan isset() yang jauh lebih cepat daripada looping foreach
        if ($cart && isset($cart[$id])) {
            
            // Validasi Qty tidak boleh kurang dari 1
            if ($qty < 1) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Qty minimal 1']);
            }

            // (Opsional) Cek Stok Realtime dari DB
            // $product = $this->productModel->find($id);
            // if ($qty > $product['stock']) {
            //    return $this->response->setJSON(['status' => 'error', 'message' => 'Stok tidak cukup!']);
            // }

            // 4. Update Data
            $cart[$id]['qty']      = $qty;
            $cart[$id]['subtotal'] = $cart[$id]['price'] * $qty;

            // 5. Simpan kembali ke session
            session()->set('cart', $cart);
            
            return $this->response->setJSON(['status' => 'success']);
        }

        return $this->response->setJSON(['status' => 'error', 'message' => 'Item tidak ditemukan']);
    }

    public function load_cart()
    {
        $cart = session()->get('cart') ?? [];
        $total = 0;
        $outputCart = [];

        foreach($cart as $key => $item) {
            $total += $item['subtotal'];
            
            // PENTING: Tambahkan 'rowid' ke dalam respon JSON
            // Karena di JavaScript view Anda memanggil item.rowid
            $item['rowid'] = $key; 
            $outputCart[] = $item;
        }

        return $this->response->setJSON([
            'cart'     => $outputCart, // Gunakan array yang sudah dimodifikasi
            'total'    => $total,
            'total_rp' => number_format($total, 0, ',', '.')
        ]);
    }

    public function clear()
    {
        session()->remove('cart');
        return redirect()->to('/transaction');
    }

    // 4. Proses Pembayaran & Simpan ke Database
    public function checkout()
    {
        $session = session();
        $cart = $session->get('cart');
        $totalPrice = 0;

        // 1. Cek Keranjang
        if (empty($cart)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Keranjang masih kosong!']);
        }

        // Hitung Total Belanja
        foreach ($cart as $item) {
            $totalPrice += $item['subtotal'];
        }

        // 2. Cek Uang Pembayaran
        $payment = $this->request->getPost('payment'); // Ambil dari input
        if ($payment < $totalPrice) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Uang pembayaran kurang!']);
        }

        // 3. Mulai Database Transaction (Biar aman)
        $db = \Config\Database::connect();
        $db->transStart();

        // A. Simpan Header Transaksi
        $invoiceNo = 'TRX-' . date('YmdHis'); // Contoh: TRX-202511280900
        $this->transactionModel->save([
            'invoice_no'  => $invoiceNo,
            'user_id'     => session()->get('id'), // ID Kasir yang login
            'total_price' => $totalPrice,
            'pay_amount'  => $payment
        ]);
        
        $transactionId = $this->transactionModel->getInsertID(); // Ambil ID transaksi barusan

        // B. Simpan Detail & Kurangi Stok
        foreach ($cart as $item) {
            // Simpan ke transaction_details
            $this->transactionDetailModel->save([
                'transaction_id' => $transactionId,
                'product_id'     => $item['id'],
                'qty'            => $item['qty'],
                'price'          => $item['price'],
                'subtotal'       => $item['subtotal']
            ]);

            // UPDATE STOK BARANG (Kurangi)
            $currentProduct = $this->productModel->find($item['id']);
            $newStock = $currentProduct['stock'] - $item['qty'];
            
            $this->productModel->update($item['id'], ['stock' => $newStock]);
        }

        $db->transComplete(); // Selesai Transaksi

        if ($db->transStatus() === FALSE) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menyimpan transaksi']);
        }

        // 4. Bersihkan Keranjang
        $session->remove('cart');

        // 5. Kirim Balikan Sukses
        return $this->response->setJSON([
            'status'     => 'success',
            'message'    => 'Transaksi Berhasil!',
            'kembalian'  => number_format($payment - $totalPrice, 0, ',', '.'),
            'invoice_no' => $invoiceNo
        ]);
    }

    // 5. Halaman Cetak Struk
    // 5. Halaman Cetak Struk (UPDATE: Ambil Data Toko Dinamis)
    public function print($invoiceNo)
    {
        // 1. Ambil Data Transaksi
        $trx = $this->transactionModel
            ->select('transactions.*, users.fullname as cashier_name')
            ->join('users', 'users.id = transactions.user_id')
            ->where('invoice_no', $invoiceNo)
            ->first();

        if (!$trx) return "Transaksi tidak ditemukan!";

        // 2. Ambil Detail Barang
        $details = $this->transactionDetailModel
            ->select('transaction_details.*, products.name as product_name')
            ->join('products', 'products.id = transaction_details.product_id')
            ->where('transaction_id', $trx['id'])
            ->findAll();

        // 3. AMBIL SETTING TOKO (PAKAI MODEL BARU)
        $settingModel = new \App\Models\SettingModel(); // Panggil Model
        $storeData = $settingModel->getSettings();      // Pakai fungsi helper tadi

        // 4. Kirim ke View
        $data = [
            'trx'     => $trx,
            'details' => $details,
            'store'   => $storeData 
        ];

        return view('transaction/print', $data);
    }
}