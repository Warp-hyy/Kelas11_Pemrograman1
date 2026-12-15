<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Auth extends BaseConfig
{
    public string $username;
    public string $passwordHash;

    public function __construct()
    {
        parent::__construct();

        $this->username = (string) env('auth.username', '');
        $this->passwordHash = (string) env('auth.passwordHash', '');
    }
}
