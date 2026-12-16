<?php

namespace App\Models;

use CodeIgniter\Model;

class BarangModel extends Model
{
    protected $table = 'logistik';

    public function getAllBarang(): array
    {
        return $this->db->query(
            'SELECT `id barang` AS id, `nama barang` AS nama_barang, `stok`, `harga`, `kategori`
            FROM `logistik`
            ORDER BY `nama barang` ASC'
        )->getResultArray();
    }

    public function getBarang(int $id): ?array
    {
        $barang = $this->db->query(
            'SELECT `id barang` AS id, `nama barang` AS nama_barang, `stok`, `harga`, `kategori`
            FROM `logistik`
            WHERE `id barang` = ?',
            [$id]
        )->getRowArray();

        return $barang ?: null;
    }

    public function createBarang(string $name, int $stock, string $price, string $category): bool
    {
        return (bool) $this->db->query(
            'INSERT INTO `logistik` (`nama barang`, `stok`, `harga`, `kategori`) VALUES (?, ?, ?, ?)',
            [$name, $stock, $price, $category]
        );
    }

    public function updateBarang(int $id, string $name, int $stock, string $price, string $category): bool
    {
        return (bool) $this->db->query(
            'UPDATE `logistik`
            SET `nama barang` = ?, `stok` = ?, `harga` = ?, `kategori` = ?
            WHERE `id barang` = ?',
            [$name, $stock, $price, $category, $id]
        );
    }

    public function deleteBarang(int $id): bool
    {
        return (bool) $this->db->query(
            'DELETE FROM `logistik` WHERE `id barang` = ?',
            [$id]
        );
    }
}
