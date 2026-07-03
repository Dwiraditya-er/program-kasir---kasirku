<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Register extends BaseController
{
    // Fungsi 1: Menampilkan Halaman Form (Tadi ini yang hilang)
    public function index()
    {
        return view('auth/register');
    }

  public function process()
    {
        // 1. Definisikan Aturan
        $rules = [
            'email'        => 'required|valid_email|is_unique[users.email]',
            'fullname'     => 'required',
            'password'     => 'required|min_length[4]',
            'confpassword' => 'matches[password]'
        ];

        // 2. Definisikan Pesan Error (Bahasa Indonesia)
        $messages = [
            'email' => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
                'is_unique'   => 'Email ini sudah terdaftar. Silakan login.'
            ],
            'fullname' => [
                'required' => 'Nama Lengkap wajib diisi.'
            ],
            'password' => [
                'required'   => 'Password wajib diisi.',
                'min_length' => 'Password minimal harus terdiri dari 4 karakter.' // <-- Ini untuk error di screenshot
            ],
            'confpassword' => [
                'matches' => 'Konfirmasi password tidak cocok dengan password di atas.'
            ]
        ];

        // 3. Jalankan Validasi (Masukkan $messages sebagai parameter kedua)
        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // --- SISA KODE KE BAWAH TETAP SAMA ---
        
        $userModel = new UserModel();
        
        $data = [
            'email'    => $this->request->getVar('email'),
            'fullname' => $this->request->getVar('fullname'),
            'password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
            'role'     => 'kasir' 
        ];

        $userModel->save($data);

        session()->setFlashdata('success', 'Registrasi berhasil! Silakan login.');
        return redirect()->to('/login');
    }
}