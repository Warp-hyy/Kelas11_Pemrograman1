<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['username', 'email', 'password', 'full_name'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Cari user berdasarkan username atau email
    public function findByUsernameOrEmail(string $login)
    {
        return $this->where('username', $login)
                    ->orWhere('email', $login)
                    ->first();
    }

    // Verifikasi login
    public function verifyLogin(string $login, string $password)
    {
        $user = $this->findByUsernameOrEmail($login);
        
        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password'])) {
            return false;
        }

        return $user;
    }

    // Cek username sudah dipakai atau belum
    public function isUsernameExists(string $username, int $excludeId = 0): bool
    {
        $builder = $this->where('username', $username);
        if ($excludeId > 0) {
            $builder->where('id !=', $excludeId);
        }
        return $builder->countAllResults() > 0;
    }

    // Cek email sudah dipakai atau belum
    public function isEmailExists(string $email, int $excludeId = 0): bool
    {
        $builder = $this->where('email', $email);
        if ($excludeId > 0) {
            $builder->where('id !=', $excludeId);
        }
        return $builder->countAllResults() > 0;
    }
}
