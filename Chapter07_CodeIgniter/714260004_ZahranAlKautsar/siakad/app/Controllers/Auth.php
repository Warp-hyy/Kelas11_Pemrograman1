<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $helpers = ['form', 'url'];

    public function login()
    {
        if (session()->get('user') !== null) {
            return redirect()->to(site_url('mahasiswa'));
        }

        return $this->formPage('Masuk', 'auth/login');
    }

    public function attempt()
    {
        $rules = [
            'email'    => 'required|valid_email|max_length[254]',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->with('oldEmail', trim((string) $this->request->getPost('email')))
                ->with('errors', $this->validator->getErrors());
        }

        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');
        $user = (new UserModel())->where('email', $email)->first();

        if ($user === null || ! password_verify($password, $user['password_hash'])) {
            return redirect()->back()
                ->with('oldEmail', $email)
                ->with('errors', ['auth' => 'Email atau password tidak sesuai.']);
        }

        session()->regenerate(true);
        session()->set('user', [
            'id'   => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
        ]);

        return redirect()->to(site_url('mahasiswa'));
    }

    public function register()
    {
        if (session()->get('user') !== null) {
            return redirect()->to(site_url('mahasiswa'));
        }

        return $this->formPage('Daftar', 'auth/register');
    }

    public function store()
    {
        $rules = [
            'name'             => 'required|max_length[150]',
            'email'            => 'required|valid_email|max_length[254]',
            'password'         => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ];

        $name = trim((string) $this->request->getPost('name'));
        $email = strtolower(trim((string) $this->request->getPost('email')));

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->with('oldName', $name)
                ->with('oldEmail', $email)
                ->with('errors', $this->validator->getErrors());
        }

        $model = new UserModel();
        $existingUser = db_connect()->query(
            'SELECT `id` FROM `users` WHERE LOWER(`email`) = ? LIMIT 1',
            [$email],
        )->getRowArray();

        if ($existingUser !== null) {
            return redirect()->back()
                ->with('oldName', $name)
                ->with('oldEmail', $email)
                ->with('errors', ['email' => 'Email tersebut sudah terdaftar.']);
        }

        $userId = $model->insert([
            'name'          => $name,
            'email'         => $email,
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
        ], true);

        if ($userId === false) {
            return redirect()->back()
                ->with('oldName', $name)
                ->with('oldEmail', $email)
                ->with('errors', $model->errors() ?: ['register' => 'Akun gagal dibuat. Silakan coba kembali.']);
        }

        session()->regenerate(true);
        session()->set('user', [
            'id'    => $userId,
            'name'  => $name,
            'email' => $email,
        ]);

        return redirect()->to(site_url('mahasiswa'))->with('success', 'Pendaftaran berhasil. Selamat datang!');
    }

    public function logout()
    {
        session()->remove('user');
        session()->regenerate(true);

        return redirect()->to(site_url('/'));
    }

    private function formPage(string $title, string $view): string
    {
        return view('auth/layout', [
            'title'   => $title,
            'content' => view($view, [
                'errors' => session()->getFlashdata('errors') ?? [],
            ]),
        ]);
    }
}
