<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $allowedFields = [
        'kode',
        'nama',
        'kategori',
        'stok',
        'satuan',
        'harga',
        'deskripsi',
    ];

    protected $validationRules = [
        'id' => 'permit_empty|integer',
        'kode' => 'required|max_length[50]|is_unique[barang.kode,id,{id}]',
        'nama' => 'required|max_length[150]',
        'kategori' => 'required|max_length[100]',
        'stok' => 'required|integer|greater_than_equal_to[0]',
        'satuan' => 'required|max_length[50]',
        'harga' => 'required|decimal|greater_than_equal_to[0]',
    ];

    protected $validationMessages = [
        'kode' => [
            'required' => 'Kode barang wajib diisi.',
            'is_unique' => 'Kode barang sudah digunakan.',
        ],
        'nama' => ['required' => 'Nama barang wajib diisi.'],
        'kategori' => ['required' => 'Kategori wajib diisi.'],
        'stok' => ['required' => 'Stok wajib diisi.'],
        'satuan' => ['required' => 'Satuan wajib diisi.'],
        'harga' => ['required' => 'Harga wajib diisi.'],
    ];
}
