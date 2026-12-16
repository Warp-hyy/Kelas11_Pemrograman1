<?php

namespace App\Models;

use CodeIgniter\Model;

class KapalModel extends Model
{
    protected $table = 'kapal';
    protected $primaryKey = 'nomor_kip';
    protected $returnType = 'array';
    protected $allowedFields = ['nomor_kip', 'equipment', 'keterangan', 'jam_stop'];

    protected $validationRules = [
        'nomor_kip' => 'required|integer',
        'equipment' => 'required|max_length[255]',
        'keterangan' => 'required|max_length[255]',
        'jam_stop' => 'required|integer',
    ];

    protected $validationMessages = [
        'nomor_kip' => [
            'required' => 'Nomor KIP wajib diisi.',
            'integer' => 'Nomor KIP harus berupa angka.',
        ],
        'equipment' => [
            'required' => 'Equipment wajib diisi.',
        ],
        'keterangan' => [
            'required' => 'Keterangan wajib diisi.',
        ],
        'jam_stop' => [
            'required' => 'Jam stop wajib diisi.',
            'integer' => 'Jam stop harus berupa angka.',
        ],
    ];
}
