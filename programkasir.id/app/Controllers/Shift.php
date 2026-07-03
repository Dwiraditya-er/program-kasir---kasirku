<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ShiftModel;

class Shift extends BaseController
{
    protected $shiftModel;

    public function __construct()
    {
        $this->shiftModel = new ShiftModel();
    }

    public function index()
    {
        $data['shifts'] = $this->shiftModel->findAll();
        return view('shift/index', $data);
    }

    public function save()
    {
        $this->shiftModel->save([
            'name'       => $this->request->getPost('name'),
            'start_time' => $this->request->getPost('start_time'),
            'end_time'   => $this->request->getPost('end_time'),
        ]);
        return redirect()->to('/shift')->with('success', 'Shift baru berhasil ditambahkan');
    }

    public function delete($id)
    {
        $this->shiftModel->delete($id);
        return redirect()->to('/shift');
    }
}