<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table            = 'settings';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['key', 'value'];
    
    // Fitur helper untuk mengambil semua setting jadi array siap pakai
    public function getSettings()
    {
        $query = $this->findAll();
        $data = [];
        foreach ($query as $row) {
            $data[$row['key']] = $row['value'];
        }
        return $data;
    }
}