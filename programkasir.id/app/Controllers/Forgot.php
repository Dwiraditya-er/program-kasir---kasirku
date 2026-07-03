<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\ResetRequestModel;

class Forgot extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        // Ambil hanya user KASIR
        $data['cashiers'] = $userModel->where('role', 'kasir')->findAll();
        return view('auth/forgot_password', $data);
    }

    public function request()
    {
        $userId = $this->request->getPost('user_id');
        $reqModel = new ResetRequestModel();

        // Cek apakah sudah pernah request dan masih pending? (Biar gak spam)
        $exist = $reqModel->where('user_id', $userId)->where('status', 'pending')->first();

        if($exist) {
            return redirect()->back()->with('error', 'Permintaan Anda sudah terkirim. Mohon tunggu Admin.');
        }

        // Simpan Request
        $reqModel->save([
            'user_id' => $userId,
            'status'  => 'pending'
        ]);

        return redirect()->to('/login')->with('success', 'Permintaan terkirim! Silakan hubungi Admin untuk persetujuan.');
    }
}