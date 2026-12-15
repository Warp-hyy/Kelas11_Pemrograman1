<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('auth_user') !== null) {
            return redirect()->to('/dashboard');
        }

        $config = config('Auth');

        return view('auth/login', [
            'configurationMissing' => $config->username === '' || $config->passwordHash === '',
        ]);
    }

    public function attempt()
    {
        $config = config('Auth');
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        if (
            $config->username !== ''
            && $config->passwordHash !== ''
            && hash_equals($config->username, $username)
            && password_verify($password, $config->passwordHash)
        ) {
            session()->regenerate(true);
            session()->set('auth_user', $config->username);

            return redirect()->to('/dashboard');
        }

        return redirect()->to('/login')->with('error', 'Username atau password tidak sesuai.');
    }

    public function logout()
    {
        session()->remove('auth_user');
        session()->regenerate(true);

        return redirect()->to('/login');
    }
}
