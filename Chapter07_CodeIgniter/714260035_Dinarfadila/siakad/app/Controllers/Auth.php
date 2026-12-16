<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('auth_user_id') !== null) {
            return redirect()->to(site_url('mahasiswa'));
        }

        helper('form');

        return view('auth/login', [
            'errors' => session()->getFlashdata('errors') ?? [],
            'error'  => session()->getFlashdata('error'),
        ]);
    }

    public function attempt()
    {
        $emailInput    = $this->request->getPost('email');
        $passwordInput = $this->request->getPost('password');
        $email         = is_string($emailInput) ? mb_strtolower(trim($emailInput)) : '';
        $password      = is_string($passwordInput) ? $passwordInput : '';

        $validation = service('validation');
        $validation->setRules([
            'email'    => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[190]'],
            'password' => ['label' => 'Kata sandi', 'rules' => 'required'],
        ], [
            'email' => [
                'valid_email' => 'Masukkan alamat email yang valid.',
                'max_length'  => 'Alamat email terlalu panjang.',
            ],
            'password' => [
                'required' => 'Kata sandi wajib diisi.',
            ],
        ]);

        if (! $validation->run(['email' => $email, 'password' => $password])) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $user = (new UserModel())->where('email', $email)->first();

        if ($user === null || ! password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau kata sandi tidak valid.');
        }

        session()->regenerate(true);
        session()->set([
            'auth_user_id'    => (int) $user['id'],
            'auth_user_name'  => $user['name'],
            'auth_user_email' => $user['email'],
        ]);

        return redirect()->to(site_url('mahasiswa'));
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('login'));
    }
}
