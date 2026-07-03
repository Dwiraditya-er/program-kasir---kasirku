<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Login extends BaseController
{
    public function index()
    {
        // Jika user sudah login, langsung arahkan ke Dashboard
        // (Controller Dashboard/Home akan otomatis pilihkan tampilan Admin atau Kasir)
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    public function auth()
    {
        $session = session();
        $db      = \Config\Database::connect();
        $builder = $db->table('users');

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // 1. Cari user
        $user = $builder->getWhere(['email' => $email])->getRowArray();

        if ($user) {
            // 2. Cek Password
            if (password_verify($password, $user['password'])) {
                
                // === LOGIKA SHIFT (Yang tadi kita bahas) ===
                if ($user['role'] == 'kasir') {
                    
                    // 1. VALIDASI BARU: Cek apakah Shift Masih Kosong/NULL?
                    // Ini yang bikin user baru register langsung tertendang keluar
                    if (empty($user['shift_start']) || empty($user['shift_end'])) {
                        $session->setFlashdata('error', 'Akun Anda belum aktif (Shift belum diatur). Silakan lapor ke Admin/Owner.');
                        return redirect()->to('/login');
                    }

                    // 2. Kalau sudah disetting, baru jalankan logika pengecekan jam
                    // date_default_timezone_set('Asia/Makassar'); 
                    $jamSekarang = date('H:i:s');
                    $jamMasuk    = $user['shift_start'];
                    $jamPulang   = $user['shift_end'];
                    $isAllowed   = false;

                    if ($jamMasuk < $jamPulang) {
                        // Shift Normal (Pagi -> Sore)
                        if ($jamSekarang >= $jamMasuk && $jamSekarang <= $jamPulang) {
                            $isAllowed = true;
                        }
                    } else {
                        // Shift Lintas Hari (Malam -> Pagi)
                        if ($jamSekarang >= $jamMasuk || $jamSekarang <= $jamPulang) {
                            $isAllowed = true;
                        }
                    }

                    if (!$isAllowed) {
                        $session->setFlashdata('error', "Gagal Login! Jam kerja Anda: $jamMasuk - $jamPulang. Sekarang pukul $jamSekarang.");
                        return redirect()->to('/login');
                    }
                }
                // ===========================================

                // 3. Simpan Session
                $ses_data = [
                    'id'         => $user['id'],
                    'fullname'   => $user['fullname'],
                    'email'      => $user['email'],
                    'role'       => $user['role'],
                    'isLoggedIn' => TRUE
                ];
                $session->set($ses_data);

                // 4. Redirect ke Dashboard
                // Controller Home.php sudah pintar, dia akan kasih tampilan 
                // 'kasir.php' kalau yang login kasir, dan 'index.php' kalau admin.
                return redirect()->to('/dashboard');
            
            } else {
                $session->setFlashdata('error', 'Password salah.');
                return redirect()->to('/login');
            }
        } else {
            $session->setFlashdata('error', 'Email tidak terdaftar.');
            return redirect()->to('/login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}