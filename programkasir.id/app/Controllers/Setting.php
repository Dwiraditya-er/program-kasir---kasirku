<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SettingModel;

class Setting extends BaseController
{
    protected $settingModel;

    public function __construct()
    {
        $this->settingModel = new SettingModel();
    }

    public function index()
    {
        // Pakai fungsi helper dari model
        $data['settings'] = $this->settingModel->getSettings();
        
        // Antisipasi data kosong
        if(empty($data['settings'])) {
            $data['settings'] = [
                'store_name' => '', 'store_address' => '', 'store_phone' => ''
            ];
        }

        return view('setting/index', $data);
    }

    public function update()
    {
        // Update satu per satu
        $this->settingModel->where('key', 'store_name')->set(['value' => $this->request->getPost('store_name')])->update();
        $this->settingModel->where('key', 'store_address')->set(['value' => $this->request->getPost('store_address')])->update();
        $this->settingModel->where('key', 'store_phone')->set(['value' => $this->request->getPost('store_phone')])->update();

        return redirect()->to('/setting')->with('success', 'Pengaturan berhasil disimpan!');
    }
    
    // --- FITUR VERIFIKASI PASSWORD (AJAX) ---
    public function verify_password()
    {
        // 1. Ambil input password dari AJAX
        $password = $this->request->getPost('password');
        $userId   = session()->get('id');

        // 2. Ambil data User Admin yang sedang login
        $userModel = new \App\Models\UserModel();
        $admin = $userModel->find($userId);

        // 3. Cek Password
        if ($admin && password_verify($password, $admin['password'])) {
            return $this->response->setJSON(['status' => 'success']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Password Admin salah!']);
        }
    }
}