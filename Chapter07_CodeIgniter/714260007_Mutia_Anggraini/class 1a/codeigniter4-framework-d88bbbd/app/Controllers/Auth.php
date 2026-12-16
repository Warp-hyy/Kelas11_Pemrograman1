<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    private UserModel $userModel;

    public function __construct()
    {
        helper('url');
        $this->userModel = new UserModel();
    }

    public function login()
    {
        if (session()->get('isLoggedIn') === true) {
            return redirect()->to(site_url('mahasiswa'));
        }

        return view('auth/login');
    }

    public function attempt()
    {
        $usernameInput = $this->request->getPost('username');
        $passwordInput = $this->request->getPost('password');

        if (! is_string($usernameInput) || ! is_string($passwordInput)) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Username atau password salah.');
        }

        $username = trim($usernameInput);
        $password = $passwordInput;

        if (! $this->validate([
            'username' => 'required',
            'password' => 'required',
        ])) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Username atau password salah.')
                ->with('loginUsername', $username);
        }

        $user = $this->userModel->where('username', $username)->first();
        if ($user === null || ! password_verify($password, $user['password'])) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Username atau password salah.')
                ->with('loginUsername', $username);
        }

        session()->regenerate(true);
        session()->set([
            'isLoggedIn' => true,
            'userId'     => $user['id'],
            'username'   => $user['username'],
        ]);

        return redirect()->to(site_url('mahasiswa'));
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('login'));
    }
}
