<?php

namespace App\Controllers;

use App\Models\UserRepository;

class Auth extends BaseController
{
    public function index()
    {
        helper(['form', 'url']);

        if (session()->get('auth_user') !== null) {
            return redirect()->to(site_url('dashboard'));
        }

        $users = new UserRepository();

        if ($users->countAll() === 0) {
            return redirect()->to(site_url('setup'));
        }

        return view('auth/login', [
            'error' => session()->getFlashdata('error'),
        ]);
    }

    public function attempt()
    {
        helper('url');

        $rules = [
            'email'    => 'required|valid_email|max_length[190]',
            'password' => 'required|max_length[72]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('login'))->withInput()->with('error', 'Email atau kata sandi tidak valid.');
        }

        $user = (new UserRepository())->findByEmail(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        if ($user === null || ! password_verify($password, $user['password_hash'])) {
            return redirect()->to(site_url('login'))->withInput()->with('error', 'Email atau kata sandi tidak cocok.');
        }

        session()->regenerate(true);
        session()->set('auth_user', [
            'id'    => (int) $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ]);

        return redirect()->to(site_url('dashboard'));
    }

    public function setup()
    {
        helper(['form', 'url']);

        if ((new UserRepository())->countAll() > 0) {
            return redirect()->to(site_url('login'));
        }

        return view('auth/setup', [
            'error'  => session()->getFlashdata('error'),
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function createFirstAdmin()
    {
        helper('url');
        $rules = [
            'name'                  => 'required|max_length[100]',
            'email'                 => 'required|valid_email|max_length[190]',
            'password'              => 'required|min_length[10]|max_length[72]',
            'password_confirmation' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('setup'))->withInput()->with('errors', $this->validator->getErrors());
        }

        $password = (string) $this->request->getPost('password');

        if (strlen($password) > 72) {
            return redirect()->to(site_url('setup'))->withInput()->with('error', 'Kata sandi maksimal 72 byte.');
        }

        $user = [
            'name'          => trim((string) $this->request->getPost('name')),
            'email'         => strtolower(trim((string) $this->request->getPost('email'))),
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role'          => 'admin',
            'created_at'    => date('Y-m-d H:i:s'),
        ];

        if (! (new UserRepository())->createInitialAdmin($user)) {
            return redirect()->to(site_url('login'))->with('error', 'Akun admin sudah dibuat atau proses setup gagal. Silakan login.');
        }

        session()->regenerate(true);
        session()->set('auth_user', [
            'id'    => db_connect()->insertID(),
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => 'admin',
        ]);

        return redirect()->to(site_url('dashboard'));
    }

    public function logout()
    {
        helper('url');
        session()->remove('auth_user');
        session()->regenerate(true);

        return redirect()->to(site_url('login'));
    }
}