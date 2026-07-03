<?php
namespace App\Controllers\Api;

use App\Controllers\BaseController;

class Login extends BaseController {
    public function auth() {
        // Karena Android mengirim POST, kita ambil datanya
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $shift    = $this->request->getPost('shift');

        // Lakukan pengecekan ke database User
        // Sesuaikan dengan model User milikmu
        $userModel = new \App\Models\UserModel(); 
        $user = $userModel->where('email', $username)->first();

        if ($user && password_verify($password, $user['password'])) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Login berhasil']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Login Gagal']);
        }
    }
}