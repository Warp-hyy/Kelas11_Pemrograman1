<?php

namespace App\Models;

use CodeIgniter\Model;

class FalahProductionModel extends Model
{
    protected $table = 'falah_production';
    protected $primaryKey = 'nim';
    protected $returnType = 'array';
    protected $allowedFields = ['nim', 'nama', 'kelas', 'prodi', 'keterangan', 'id_matkul'];

    protected $validationRules = [
        'nim'        => 'required|numeric',
        'nama'       => 'required|max_length[60]',
        'kelas'      => 'required|max_length[60]',
        'prodi'      => 'required|max_length[60]',
        'keterangan' => 'required|max_length[60]',
        'id_matkul'  => 'required|numeric',
    ];
}
