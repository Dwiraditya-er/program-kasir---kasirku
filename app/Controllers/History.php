<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TransactionModel;

class History extends BaseController
{
    protected $transactionModel;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
    }

    public function index()
    {
        $userId = session()->get('id');
        $role   = session()->get('role');

        $startDate = $this->request->getGet('start_date');
        $endDate   = $this->request->getGet('end_date');

        if (empty($startDate) || empty($endDate)) {
            $startDate = date('Y-m-d');
            $endDate   = date('Y-m-d');
        }

        $model = $this->transactionModel;

        // Select & Join
        $model->select('transactions.*, users.fullname as kasir_name')
              ->join('users', 'users.id = transactions.user_id');

        // Filter Role Kasir
        if ($role == 'kasir') {
            $model->where('transactions.user_id', $userId);
        }
        
        // Filter Tanggal & Pagination
        $transactions = $model
            ->where('DATE(transactions.created_at) >=', $startDate)
            ->where('DATE(transactions.created_at) <=', $endDate)
            ->orderBy('transactions.created_at', 'DESC')
            ->paginate(10, 'history'); // Group name: 'history'

        $data = [
            'transactions' => $transactions,
            // PENTING: only() menjaga agar filter tanggal tidak hilang saat klik halaman 2
            'pager'        => $model->pager->only(['start_date', 'end_date']), 
            'start_date'   => $startDate,
            'end_date'     => $endDate, // <--- JANGAN LUPA KOMA DI SINI
            
            // Logika halaman aktif untuk penomoran tabel (No 1, 11, 21...)
            'currentPage'  => $this->request->getVar('page_history') ? $this->request->getVar('page_history') : 1
        ];

        return view('history/index', $data);
    }
}