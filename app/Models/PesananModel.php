<?php

namespace App\Models;

use CodeIgniter\Model;

class PesananModel extends Model
{
    protected $table = 'pesanan';

    protected $primaryKey = 'id';

    protected $allowedFields = [

        'user_id',
        'total_harga',
        'status_pesanan',
        'alamat_pengiriman',
        'nomor_hp'

    ];
}