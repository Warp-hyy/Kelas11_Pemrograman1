<?php

namespace App\Models;

class UserRepository
{
    private $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    public function countAll(): int
    {
        return $this->db->table('users')->countAllResults();
    }

    public function countAdmins(): int
    {
        return $this->db->table('users')->where('role', 'admin')->countAllResults();
    }

    public function findByEmail(string $email): ?array
    {
        $user = $this->db->table('users')->where('email', $email)->get()->getRowArray();

        return $user ?: null;
    }

    public function findById(int $id): ?array
    {
        $user = $this->db->table('users')->where('id', $id)->get()->getRowArray();

        return $user ?: null;
    }

    public function findAll(): array
    {
        return $this->db->table('users')->orderBy('name', 'ASC')->get()->getResultArray();
    }

    public function emailExists(string $email, ?int $exceptId = null): bool
    {
        $builder = $this->db->table('users')->where('email', $email);

        if ($exceptId !== null) {
            $builder->where('id !=', $exceptId);
        }

        return $builder->countAllResults() > 0;
    }

    public function createInitialAdmin(array $user): bool
    {
        $this->db->transBegin();
        $this->db->query('SELECT id FROM users FOR UPDATE');

        if ($this->countAll() > 0) {
            $this->db->transRollback();

            return false;
        }

        $saved = $this->db->table('users')->insert($user);

        if (! $saved || ! $this->db->transStatus()) {
            $this->db->transRollback();

            return false;
        }

        return $this->db->transCommit();
    }

    public function insert(array $user): bool
    {
        return $this->db->table('users')->insert($user);
    }

    public function update(int $id, array $values): bool
    {
        return $this->db->table('users')->where('id', $id)->update($values);
    }

    public function delete(int $id): bool
    {
        return $this->db->table('users')->where('id', $id)->delete();
    }
}