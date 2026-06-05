<?php

namespace App\Models;

use CodeIgniter\Model;

class PembayaranModel extends Model
{
    protected $table = 'pembayaran';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'pesanan_id',
        'metode_pembayaran',
        'jumlah_bayar',
        'ongkir',
        'status_pembayaran',
        'tanggal_bayar',
        'bukti_pembayaran'
    ];

    protected $useTimestamps = false;
}