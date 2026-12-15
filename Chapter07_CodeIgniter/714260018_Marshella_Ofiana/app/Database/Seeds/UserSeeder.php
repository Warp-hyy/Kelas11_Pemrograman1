<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
    $this->db->table('users')->insert([
    'name'          => 'Admin',
    'username'      => 'admin',
    'password_hash' => password_hash('admin123', PASSWORD_DEFAULT),
    'role'          => 'admin',
]);
    }
}
