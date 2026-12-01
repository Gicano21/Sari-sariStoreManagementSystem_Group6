<?php

namespace App\Models;

use CodeIgniter\Model;

class SaleModel extends Model
{
    protected $table = 'sales';
    protected $primaryKey = 'sale_id';
    protected $returnType = 'array';
    protected $allowedFields = ['owner_id', 'counter_user_id', 'sale_datetime'];
}
