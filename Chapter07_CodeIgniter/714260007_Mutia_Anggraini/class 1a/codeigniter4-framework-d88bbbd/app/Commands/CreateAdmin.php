<?php

namespace App\Commands;

use App\Models\UserModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class CreateAdmin extends BaseCommand
{
    protected $group       = 'Auth';
    protected $name        = 'auth:create-admin';
    protected $description = 'Create an administrator account for SIAKAD.';
    protected $usage       = 'auth:create-admin';

    public function run(array $params)
    {
        $username = trim(CLI::prompt('Username', null, 'required|min_length[3]|max_length[100]'));
        $password = CLI::prompt('Password', null, 'required|min_length[12]');
        $confirm  = CLI::prompt('Confirm password', null, 'required');

        if ($password !== $confirm) {
            CLI::error('Passwords do not match.');

            return EXIT_ERROR;
        }

        $userModel = new UserModel();
        if ($userModel->where('username', $username)->first() !== null) {
            CLI::error('That username already exists.');

            return EXIT_ERROR;
        }

        if ($userModel->insert([
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT),
        ]) === false) {
            CLI::error('The administrator account could not be created.');

            return EXIT_ERROR;
        }

        CLI::write('Administrator account created successfully.', 'green');

        return EXIT_SUCCESS;
    }
}
