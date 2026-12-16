<?php

namespace App\Models;

class MahasiswaRepository
{
    public const COLUMNS = [
        'nim',
        'nama_mahasiswa',
        'kelas',
        'prodi',
        'keterangan',
        'id_matkul',
    ];

    private $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    public function findAll(string $search = ''): array
    {
        $builder = $this->db->table('mahasiswa');

        if ($search !== '') {
            $builder->groupStart();

            foreach (self::COLUMNS as $index => $column) {
                if ($index === 0) {
                    $builder->like($column, $search);
                } else {
                    $builder->orLike($column, $search);
                }
            }

            $builder->groupEnd();
        }

        return $builder
            ->orderBy('nim', 'ASC')
            ->orderBy('nama_mahasiswa', 'ASC')
            ->get()
            ->getResultArray();
    }

    public function countAll(): int
    {
        return $this->db->table('mahasiswa')->countAllResults();
    }

    public function insert(array $values): bool
    {
        return $this->db->table('mahasiswa')->insert($values);
    }

    public function updateExact(array $original, array $values): bool
    {
        if ($this->matchingRow($original)->countAllResults() === 0) {
            return false;
        }

        return $this->matchingRow($original)->update($values, null, 1);
    }

    public function deleteExact(array $original): bool
    {
        if ($this->matchingRow($original)->countAllResults() === 0) {
            return false;
        }

        return $this->matchingRow($original)->delete(null, 1);
    }

    private function matchingRow(array $row)
    {
        $builder = $this->db->table('mahasiswa');

        foreach (self::COLUMNS as $column) {
            if ($column === 'nim') {
                $builder->where($column, $row[$column]);
                continue;
            }

            $builder->where('BINARY `' . $column . '`', $row[$column], false);
        }

        return $builder;
    }
}