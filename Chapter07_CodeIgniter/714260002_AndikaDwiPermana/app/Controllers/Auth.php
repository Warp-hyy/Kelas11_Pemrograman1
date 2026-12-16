<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    private UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function register()
    {
        if (session()->has('user_id')) {
            return redirect()->to(site_url('mahasiswa'));
        }

        return view('auth/register', [
            'pageTitle'  => 'Daftar',
            'validation' => service('validation'),
            'input'      => [],
        ]);
    }

    public function registerSubmit()
    {
        if (session()->has('user_id')) {
            return redirect()->to(site_url('mahasiswa'));
        }

        $input = [
            'name'  => trim((string) $this->request->getPost('name')),
            'email' => strtolower(trim((string) $this->request->getPost('email'))),
        ];
        $rules = [
            'name'             => 'required|max_length[100]',
            'email'            => 'required|valid_email|max_length[255]|is_unique[app_users.email]',
            'password'         => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return view('auth/register', [
                'pageTitle'  => 'Daftar',
                'validation' => $this->validator,
                'input'      => $input,
            ]);
        }

        $algorithm = defined('PASSWORD_ARGON2ID') ? PASSWORD_ARGON2ID : PASSWORD_DEFAULT;
        $userId = $this->userModel->insert([
            'name'          => $input['name'],
            'email'         => $input['email'],
            'password_hash' => password_hash((string) $this->request->getPost('password'), $algorithm),
        ]);

        if ($userId === false) {
            $validation = service('validation');
            $validation->setError('register', 'Akun tidak dapat dibuat. Silakan coba kembali.');

            return view('auth/register', [
                'pageTitle'  => 'Daftar',
                'validation' => $validation,
                'input'      => $input,
            ]);
        }

        return redirect()
            ->to(site_url('login'))
            ->with('success', 'Akun berhasil dibuat. Silakan masuk untuk melanjutkan.');
    }

    public function login()
    {
        if (session()->has('user_id')) {
            return redirect()->to(site_url('mahasiswa'));
        }

        return view('auth/login', [
            'pageTitle'  => 'Masuk',
            'validation' => service('validation'),
            'email'      => '',
        ]);
    }

    public function loginSubmit()
    {
        if (session()->has('user_id')) {
            return redirect()->to(site_url('mahasiswa'));
        }

        $email = strtolower(trim((string) $this->request->getPost('email')));
        $rules = [
            'email'    => 'required|valid_email|max_length[255]',
            'password' => 'required|max_length[72]',
        ];

        if (! $this->validate($rules)) {
            return view('auth/login', [
                'pageTitle'  => 'Masuk',
                'validation' => $this->validator,
                'email'      => $email,
            ]);
        }

        $user = $this->userModel->where('email', $email)->first();

        if ($user === null || ! password_verify((string) $this->request->getPost('password'), $user['password_hash'])) {
            $validation = service('validation');
            $validation->setError('login', 'Email atau kata sandi tidak sesuai.');

            return view('auth/login', [
                'pageTitle'  => 'Masuk',
                'validation' => $validation,
                'email'      => $email,
            ]);
        }

        session()->regenerate(true);
        session()->set([
            'user_id'    => $user['id'],
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
        ]);

        return redirect()->to(site_url('mahasiswa'));
    }

    public function logout()
    {
        session()->remove(['user_id', 'user_name', 'user_email']);
        session()->regenerate(true);

        return redirect()->to(site_url('/'))->with('success', 'Anda berhasil keluar.');
    }
}
