<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\TransactionModel;

class Home extends BaseController
{
    protected $productModel;
    protected $transModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->transModel   = new TransactionModel();
    }

    public function index()
    {
        $db = \Config\Database::connect();
        $role = session()->get('role');
        $userId = session()->get('id');
        $today = date('Y-m-d');

        // ==========================================
        // SKENARIO 1: JIKA YANG LOGIN ADALAH KASIR
        // ==========================================
        if ($role == 'kasir') {
            
            // 1. Hitung Penjualan & Transaksi Saya
            $salesData = $this->transModel
                ->selectSum('total_price')
                ->where('user_id', $userId)
                ->where('DATE(created_at)', $today)
                ->first();
            
            $mySales = $salesData['total_price'] ?? 0;

            $myCount = $this->transModel
                ->where('user_id', $userId)
                ->where('DATE(created_at)', $today)
                ->countAllResults();

            // 2. [BARU] Hitung Stok Menipis (Misal batasnya 10)
            // Kita hitung agar bisa dikirim ke View Kasir
            $lowStock = $this->productModel->where('stock <=', 10)->countAllResults();

            $data = [
                'title'     => 'Dashboard Kasir',
                'user'      => session()->get('fullname'),
                'my_sales'  => $mySales,
                'my_count'  => $myCount,
                'low_stock' => $lowStock // <--- DATA INI KITA KIRIM KE VIEW
            ];

            return view('dashboard/kasir', $data); 
        }

        // ==========================================
        // SKENARIO 2: JIKA ADMIN (Biarkan seperti sebelumnya)
        // ==========================================
        
        $trxToday = $this->transModel->where('DATE(created_at)', $today)->countAllResults();
        
        $omsetTodayData = $this->transModel->selectSum('total_price')->where('DATE(created_at)', $today)->first();
        $omsetToday = $omsetTodayData['total_price'] ?? 0;

        $totalOmsetData = $this->transModel->selectSum('total_price')->first();
        $totalOmset = $totalOmsetData['total_price'] ?? 0;

        $profitToday = $omsetToday * 0.2; 
        
        $lowStock = $this->productModel->where('stock <=', 10)->countAllResults();

        $expiredCount = 0;
        if ($db->fieldExists('expired_date', 'products')) {
            $expiredCount = $this->productModel
                ->where('expired_date <', date('Y-m-d')) 
                ->where('expired_date !=', null)
                ->where('stock >', 0) 
                ->countAllResults();
        }

        $chartData = $this->transModel
            ->select("DATE(created_at) as tgl, SUM(total_price) as total")
            ->where('created_at >=', date('Y-m-d', strtotime('-7 days')))
            ->groupBy('DATE(created_at)')
            ->orderBy('tgl', 'ASC')
            ->findAll();

        $recentTrx = $this->transModel
            ->select('transactions.*, users.fullname as kasir')
            ->join('users', 'users.id = transactions.user_id')
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->find();

        $data = [
            'title'         => 'Dashboard Admin',
            'omset_today'   => $omsetToday,
            'profit_today'  => $profitToday,
            'total_omset'   => $totalOmset,
            'trx_today'     => $trxToday,
            'low_stock'     => $lowStock,
            'expired_count' => $expiredCount, 
            'chart_data'    => $chartData,
            'recent_trx'    => $recentTrx
        ];

        return view('dashboard/index', $data);
    }
}