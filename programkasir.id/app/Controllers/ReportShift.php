<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransactionModel;

class ReportShift extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $userId = session()->get('id');
        $today  = date('Y-m-d');

       // 1. Hitung Ringkasan (Total Uang, Uang Masuk & Total Transaksi)
        $trxModel = new TransactionModel();
        $summary = $trxModel
            ->selectSum('total_price', 'omset')      // Total Harga Barang (Pendapatan Bersih)
            ->selectSum('pay_amount', 'uang_fisik')  // Total Uang Diterima (Dari Pembeli)
            ->selectCount('id', 'jumlah')            // Jumlah Struk
            ->where('user_id', $userId)
            ->where('DATE(created_at)', $today)
            ->first();

        // 2. Rincian Barang Terjual (Join 3 Tabel: Detail -> Transaksi -> Produk)
        $items = $db->table('transaction_details')
            ->select('products.name, products.barcode, SUM(transaction_details.qty) as total_qty, SUM(transaction_details.subtotal) as total_sales')
            ->join('transactions', 'transactions.id = transaction_details.transaction_id')
            ->join('products', 'products.id = transaction_details.product_id')
            ->where('transactions.user_id', $userId)
            ->where('DATE(transactions.created_at)', $today)
            ->groupBy('transaction_details.product_id')
            ->get()->getResultArray();

        $data = [
            'summary' => $summary,
            'items'   => $items,
            'date'    => date('d F Y')
        ];

        return view('report_shift/index', $data);
    }
}