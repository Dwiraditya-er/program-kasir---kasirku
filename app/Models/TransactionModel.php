<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table            = 'transactions';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['invoice_no', 'user_id', 'total_price','pay_amount'];
    protected $useTimestamps    = true;
}