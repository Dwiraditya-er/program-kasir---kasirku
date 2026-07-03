<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Report extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $bulanIni = date('m');
        $tahunIni = date('Y');

        // 1. Hitung Omset Bulan Ini (Total Penjualan)
        $omset = $db->table('transactions')
            ->selectSum('total_price')
            ->where('MONTH(created_at)', $bulanIni)
            ->where('YEAR(created_at)', $tahunIni)
            ->get()->getRow()->total_price ?? 0;

        // 2. Hitung Profit Bulan Ini (Total Laba Bersih)
        // Rumus: (Harga Jual - Harga Beli) * Qty
        $profit = $db->table('transaction_details')
            ->selectSum('((transaction_details.price - products.buy_price) * transaction_details.qty)', 'total_profit')
            ->join('products', 'products.id = transaction_details.product_id')
            ->join('transactions', 'transactions.id = transaction_details.transaction_id')
            ->where('MONTH(transactions.created_at)', $bulanIni)
            ->where('YEAR(transactions.created_at)', $tahunIni)
            ->get()->getRow()->total_profit ?? 0;

        // 3. Hitung Total Transaksi Bulan Ini
        $trxCount = $db->table('transactions')
            ->where('MONTH(created_at)', $bulanIni)
            ->where('YEAR(created_at)', $tahunIni)
            ->countAllResults();

        // Kirim semua data ke View
        $data = [
            'omset_month' => $omset,
            'profit_month'=> $profit,
            'trx_month'   => $trxCount
        ];

        return view('report/index', $data);
    }

    // --- FITUR BARU: RIWAYAT TRANSAKSI (FILTER TANGGAL) ---
    public function history()
    {
        $db = \Config\Database::connect();
        $request = service('request'); // Panggil service request manual

        // 1. Ambil Input Tanggal dari URL (GET)
        $startDate = $request->getGet('start_date');
        $endDate   = $request->getGet('end_date');

        // 2. Siapkan Query Builder
        $builder = $db->table('transactions');
        $builder->select('transactions.*, users.fullname as kasir');
        $builder->join('users', 'users.id = transactions.user_id');
        $builder->orderBy('transactions.created_at', 'DESC');

        // 3. Logika Filter
        if ($startDate && $endDate) {
            // Jika Admin memilih tanggal, filter sesuai range
            $builder->where("DATE(transactions.created_at) >=", $startDate);
            $builder->where("DATE(transactions.created_at) <=", $endDate);
        } else {
            // Default (Jika baru dibuka): Tampilkan Bulan Ini saja biar tidak berat
            $builder->where("MONTH(transactions.created_at)", date('m'));
            $builder->where("YEAR(transactions.created_at)", date('Y'));
        }

        // Eksekusi Query
        $transactions = $builder->get()->getResultArray();

        // 4. Hitung Total Omset dari data yang difilter
        $totalOmset = 0;
        foreach ($transactions as $trx) {
            $totalOmset += $trx['total_price'];
        }

        $data = [
            'title'        => 'Riwayat Transaksi',
            'transactions' => $transactions,
            'start_date'   => $startDate, // Kirim balik biar input tanggal tidak reset
            'end_date'     => $endDate,
            'total_omset'  => $totalOmset
        ];

        return view('report/history', $data);
    }

    // --- API DATA GRAFIK (HARIAN) ---
    public function chart_daily()
    {
        $db = \Config\Database::connect();
        
        $query = $db->query("
            SELECT 
                DATE(t.created_at) as tgl,
                SUM(td.price * td.qty) as omset,
                SUM((td.price - p.buy_price) * td.qty) as profit
            FROM transactions t
            JOIN transaction_details td ON t.id = td.transaction_id
            JOIN products p ON td.product_id = p.id
            WHERE MONTH(t.created_at) = MONTH(CURRENT_DATE()) 
            AND YEAR(t.created_at) = YEAR(CURRENT_DATE())
            GROUP BY DATE(t.created_at)
            ORDER BY tgl ASC
        ");

        return $this->response->setJSON($query->getResultArray());
    }

    // --- API DATA KASIR (DONAT & TABEL) ---
    public function chart_cashier()
    {
        $db = \Config\Database::connect();

        $query = $db->query("
            SELECT 
                u.fullname as kasir,
                COUNT(t.id) as jumlah_transaksi,
                SUM(t.total_price) as total_pendapatan
            FROM transactions t
            JOIN users u ON u.id = t.user_id
            WHERE MONTH(t.created_at) = MONTH(CURRENT_DATE())
            AND YEAR(t.created_at) = YEAR(CURRENT_DATE())
            GROUP BY t.user_id
            ORDER BY total_pendapatan DESC
        ");

        return $this->response->setJSON($query->getResultArray());
    }
}