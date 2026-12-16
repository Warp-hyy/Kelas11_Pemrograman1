<?php

namespace App\Commands;

use App\Models\UserModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class CreateAdmin extends BaseCommand
{
    protected $group       = 'SIAKAD';
    protected $name        = 'siakad:create-admin';
    protected $description = 'Create an administrator account with a generated one-time password.';
    protected $usage       = 'siakad:create-admin';

    public function run(array $params)
    {
        $email = strtolower(trim(CLI::prompt('Email admin', null, ['required', 'valid_email', 'max_length[190]'])));
        $name  = trim(CLI::prompt('Nama admin', 'Administrator', ['required', 'max_length[100]']));
        $model = new UserModel();

        if ($model->where('email', $email)->first() !== null) {
            CLI::error('Email tersebut sudah memiliki akun admin.');

            return 1;
        }

        $password = rtrim(strtr(base64_encode(random_bytes(24)), '+/', '-_'), '=');
        $created  = $model->insert([
            'name'          => $name,
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        if ($created === false) {
            CLI::error('Akun admin gagal dibuat.');

            return 1;
        }

        CLI::write('Akun admin berhasil dibuat untuk ' . $email . '.', 'green');
        CLI::write('Kata sandi awal (hanya ditampilkan sekali): ' . $password, 'yellow');
        CLI::write('Simpan kata sandi ini di tempat yang aman.');

        return 0;
    }
}
