<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\ShiftModel; // LOAD MODEL SHIFT
use App\Models\ResetRequestModel;

class Employee extends BaseController
{
    protected $userModel;
    protected $shiftModel;
    protected $resetRequestModel; // Baru

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->shiftModel = new ShiftModel();
        $this->resetRequestModel = new ResetRequestModel(); // Load
    }

    public function index()
    {
        $data['admins']   = $this->userModel->where('role', 'admin')->findAll();
        $data['cashiers'] = $this->userModel->where('role', 'kasir')->findAll();
        
        // TAMBAHAN: Kirim data shifts agar bisa dicocokkan di tabel
        $data['shifts']   = $this->shiftModel->findAll(); 

        // Data Request Reset Password
        $data['requests'] = $this->resetRequestModel
            ->select('reset_requests.id as req_id, reset_requests.created_at as req_date, users.fullname, users.email, users.id as user_id')
            ->join('users', 'users.id = reset_requests.user_id')
            ->where('status', 'pending')
            ->findAll();

        return view('employee/index', $data);
    }

    // --- FUNGSI APPROVE RESET PASSWORD ---
    public function approve_reset()
    {
        $reqId  = $this->request->getPost('req_id');
        $userId = $this->request->getPost('user_id');
        $newPass= $this->request->getPost('new_password');

        // 1. Update Password User
        $this->userModel->update($userId, [
            'password' => password_hash($newPass, PASSWORD_DEFAULT)
        ]);

        // 2. Tandai Request Selesai
        $this->resetRequestModel->update($reqId, ['status' => 'completed']);

        return redirect()->to('/employee')->with('success', 'Password pegawai berhasil direset!');
    }

    public function create()
    {
        // KIRIM DATA SHIFT KE VIEW
        $data['shifts'] = $this->shiftModel->findAll();
        return view('employee/create', $data);
    }

    public function edit($id)
    {
        // KIRIM DATA SHIFT KE VIEW
        $data['employee'] = $this->userModel->find($id);
        $data['shifts'] = $this->shiftModel->findAll();
        return view('employee/edit', $data);
    }

    public function save()
    {
        if (!$this->validate([
            'email'    => 'required|valid_email|is_unique[users.email]',
            'fullname' => 'required',
            'password' => 'required|min_length[4]',
            'shift_id' => 'required', // Validasi ID shift
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // AMBIL JAM DARI SHIFT YANG DIPILIH
        $shiftId = $this->request->getPost('shift_id');
        $shiftData = $this->shiftModel->find($shiftId);

        $this->userModel->save([
            'email'       => $this->request->getPost('email'),
            'fullname'    => $this->request->getPost('fullname'),
            'password'    => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'        => 'kasir',
            'shift_start' => $shiftData['start_time'], // Simpan Jamnya
            'shift_end'   => $shiftData['end_time'],   // Simpan Jamnya
        ]);

        return redirect()->to('/employee');
    }

    public function update($id)
    {
        // AMBIL JAM DARI SHIFT YANG DIPILIH
        $shiftId = $this->request->getPost('shift_id');
        $shiftData = $this->shiftModel->find($shiftId);

        $data = [
            'fullname'    => $this->request->getPost('fullname'),
            'email'       => $this->request->getPost('email'),
            'shift_start' => $shiftData['start_time'],
            'shift_end'   => $shiftData['end_time'],
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $data);
        return redirect()->to('/employee');
    }

    // --- FUNGSI HAPUS PEGAWAI ---
    public function delete($id)
    {
        // 1. Cek apakah user ada di database
        $user = $this->userModel->find($id);

        if (!$user) {
            return redirect()->to('/employee')->with('error', 'Data pegawai tidak ditemukan.');
        }

        // 2. Proteksi: Admin tidak boleh menghapus dirinya sendiri yang sedang login
        if ($id == session()->get('id')) {
            return redirect()->to('/employee')->with('error', 'Anda tidak dapat menghapus akun sendiri!');
        }

        // 3. Hapus data
        $this->userModel->delete($id);

        return redirect()->to('/employee')->with('success', 'Pegawai berhasil dihapus.');
    }

    // --- FITUR ASSIGN SHIFT CEPAT ---
    
    public function assignShift()
    {
        // 1. Ambil Input dari Form
        $userId  = $this->request->getPost('user_id');
        $shiftId = $this->request->getPost('shift_id');

        // 2. Ambil Data Jam dari Tabel Shift
        $shiftData = $this->shiftModel->find($shiftId);

        if (!$shiftData) {
            return redirect()->back()->with('error', 'Data shift tidak ditemukan.');
        }

        // 3. Update User dengan Jam Baru
        $this->userModel->update($userId, [
            'shift_start' => $shiftData['start_time'],
            'shift_end'   => $shiftData['end_time']
        ]);

        return redirect()->to('/employee')->with('success', 'Shift pegawai berhasil diperbarui!');
    }
}