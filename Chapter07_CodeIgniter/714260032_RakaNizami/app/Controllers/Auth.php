<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    private const SETUP_LOCK = 'tamih_first_user_setup';

    public function login(): string|RedirectResponse
    {
        if (session()->has('user_id')) {
            return redirect()->to(site_url('dashboard'));
        }

        $users = new UserModel();

        return view('auth/login', [
            'setupAvailable' => $users->countAllResults() === 0,
            'title'          => 'Masuk | TAMIH',
        ]);
    }

    public function attemptLogin(): RedirectResponse
    {
        if (! $this->validate([
            'email'    => 'required|valid_email|max_length[190]',
            'password' => 'required',
        ])) {
            return redirect()->to(site_url('login'))
                ->with('errors', $this->validator->getErrors());
        }

        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');
        $users    = new UserModel();
        $user     = $users->where('email', $email)->first();

        if ($user === null || ! password_verify($password, $user['password_hash'])) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Email atau kata sandi tidak valid.');
        }

        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            $users->update($user['id'], [
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);
        }

        session()->regenerate(true);
        session()->set([
            'user_id'    => $user['id'],
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
        ]);

        return redirect()->to(site_url('dashboard'));
    }

    public function setup(): string|RedirectResponse
    {
        if (! $this->isLocalRequest()) {
            return redirect()->to(site_url('/'))
                ->with('error', 'Setup akun awal hanya tersedia dari komputer ini.');
        }

        $users = new UserModel();

        if ($users->countAllResults() > 0) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Penyiapan akun awal sudah selesai.');
        }

        return view('auth/setup', [
            'title' => 'Buat Akun Awal | TAMIH',
        ]);
    }

    public function createFirstUser(): RedirectResponse
    {
        if (! $this->isLocalRequest()) {
            return redirect()->to(site_url('/'))
                ->with('error', 'Setup akun awal hanya tersedia dari komputer ini.');
        }

        $users = new UserModel();

        if ($users->countAllResults() > 0) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Penyiapan akun awal sudah selesai.');
        }

        if (! $this->validate([
            'name'             => 'required|max_length[100]',
            'email'            => 'required|valid_email|max_length[190]',
            'password'         => 'required|min_length[12]|max_length[255]',
            'password_confirm' => 'required|matches[password]',
        ])) {
            return redirect()->to(site_url('setup'))
                ->with('errors', $this->validator->getErrors());
        }

        $db       = db_connect();
        $lock     = $db->query('SELECT GET_LOCK(?, 5) AS acquired', [self::SETUP_LOCK])->getRowArray();

        if ((int) ($lock['acquired'] ?? 0) !== 1) {
            return redirect()->to(site_url('setup'))
                ->with('error', 'Setup sedang digunakan. Coba lagi sebentar.');
        }

        try {
            if ($users->countAllResults() > 0) {
                return redirect()->to(site_url('login'))
                    ->with('error', 'Penyiapan akun awal sudah selesai.');
            }

            $db->transBegin();
            $userId = $users->insert([
                'name'          => trim((string) $this->request->getPost('name')),
                'email'         => strtolower(trim((string) $this->request->getPost('email'))),
                'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            ], true);

            if ($userId === false || $db->transStatus() === false) {
                $db->transRollback();

                return redirect()->to(site_url('setup'))
                    ->with('error', 'Akun tidak dapat dibuat. Periksa kembali data yang dimasukkan.');
            }

            if ($db->transCommit() === false) {
                $db->transRollback();

                return redirect()->to(site_url('setup'))
                    ->with('error', 'Akun tidak dapat dibuat. Coba lagi.');
            }
        } finally {
            $db->query('SELECT RELEASE_LOCK(?)', [self::SETUP_LOCK]);
        }

        session()->regenerate(true);
        session()->set([
            'user_id'    => $userId,
            'user_name'  => trim((string) $this->request->getPost('name')),
            'user_email' => strtolower(trim((string) $this->request->getPost('email'))),
        ]);

        return redirect()->to(site_url('dashboard'));
    }

    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to(site_url('/'));
    }

    private function isLocalRequest(): bool
    {
        return in_array($this->request->getIPAddress(), ['127.0.0.1', '::1'], true);
    }
}
