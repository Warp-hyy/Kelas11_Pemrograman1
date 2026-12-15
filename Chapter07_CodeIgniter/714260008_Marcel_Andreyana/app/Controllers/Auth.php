<?php

namespace App\Controllers;

use App\Models\PenggunaModel;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    public function registerForm(): string
    {
        return view('auth/register');
    }

    public function register(): RedirectResponse
    {
        $rules = [
            'nama_pengguna'         => 'required|max_length[60]',
            'email'                 => 'required|valid_email|max_length[60]|is_unique[tb_pengguna.email]',
            'password'              => 'required|min_length[8]|max_length[72]',
            'password_confirmation' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $post = $this->request->getPost();

        model(PenggunaModel::class)->insert([
            'nama_pengguna' => trim($post['nama_pengguna']),
            'email'         => strtolower(trim($post['email'])),
            'password'      => password_hash($post['password'], PASSWORD_BCRYPT),
            'role'          => 'tamu',
            'id_kamar'      => 0,
            'id_transaksi'  => 0,
            'id_scan'       => 0,
        ]);

        return redirect()->to(site_url('login'))->with('success', 'Pendaftaran berhasil. Silakan masuk.');
    }

    public function loginForm(): string
    {
        return view('auth/login');
    }

    public function login(): RedirectResponse
    {
        if (! $this->validate([
            'email'    => 'required|valid_email|max_length[60]',
            'password' => 'required|max_length[72]',
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $post    = $this->request->getPost();
        $email   = strtolower(trim($post['email']));
        $password = $post['password'];
        $model   = model(PenggunaModel::class);
        $account = $model->where('email', $email)->first();

        if ($account === null || ! $this->verifyPassword($account['password'], $password)) {
            return redirect()->back()->withInput()->with('error', 'Email atau kata sandi tidak sesuai.');
        }

        if (password_get_info($account['password'])['algo'] === null) {
            $model->update((int) $account['id_pengguna'], [
                'password' => password_hash($password, PASSWORD_BCRYPT),
            ]);
        }

        session()->regenerate(true);
        session()->set('auth_user', [
            'id'    => (int) $account['id_pengguna'],
            'name'  => $account['nama_pengguna'],
            'email' => $account['email'],
            'role'  => $account['role'],
        ]);

        return redirect()->to(site_url('akun'));
    }

    public function logout(): RedirectResponse
    {
        session()->remove('auth_user');
        session()->regenerate(true);

        return redirect()->to(site_url('/'))->with('success', 'Kamu berhasil keluar.');
    }

    private function verifyPassword(string $storedPassword, string $password): bool
    {
        if (password_get_info($storedPassword)['algo'] !== null) {
            return password_verify($password, $storedPassword);
        }

        return hash_equals($storedPassword, $password);
    }
}
