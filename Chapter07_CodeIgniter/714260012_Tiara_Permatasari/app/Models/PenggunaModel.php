<?php

namespace App\Models;

use CodeIgniter\Model;

class PenggunaModel extends Model
{
    protected $table         = 'tb_pengguna';
    protected $primaryKey    = 'id_pengguna';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'nama_pengguna',
        'email',
        'password',
        'role',
        'id_kamar',
        'id_transaksi',
        'id_scan',
    ];

    protected $useTimestamps = false;
}
