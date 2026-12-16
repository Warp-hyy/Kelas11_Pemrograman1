<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        return view('login');
    }

    public function authenticate()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $user = (new UserModel())
            ->where('username', $username)
            ->first();

        $authenticated = $user !== null && password_verify($password, $user['password_hash']);
        $validUsername = getenv('AUTH_USERNAME') ?: 'admin';
        $validPassword = getenv('AUTH_PASSWORD') ?: 'admin';

        if ($user === null && $username === $validUsername && $password === $validPassword) {
            $authenticated = true;
        }

        if (! $authenticated) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Username atau password tidak sesuai.');
        }

        session()->regenerate();
        session()->set([
            'logged_in' => true,
            'username' => $user['username'] ?? $validUsername,
        ]);

        return redirect()->to('/dashboard');
    }

    public function register()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }

        return view('register');
    }

    public function createAccount()
    {
        $data = [
            'username' => trim((string) $this->request->getPost('username')),
            'password' => (string) $this->request->getPost('password'),
            'password_confirm' => (string) $this->request->getPost('password_confirm'),
        ];

        $rules = [
            'username' => 'required|min_length[3]|max_length[50]|alpha_numeric_punct|is_unique[users.username]',
            'password' => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validateData($data, $rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $users = new UserModel();
        $result = $users->insert([
            'username' => $data['username'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
        ]);

        if ($result === false) {
            $this->logger->error('Failed to create user account.', [
                'username' => $data['username'],
                'validation_errors' => $users->errors(),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('errors', ['Akun gagal dibuat. Silakan coba kembali.']);
        }

        return redirect()->to('/login')
            ->with('success', 'Pendaftaran berhasil. Silakan masuk dengan akun baru Anda.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda telah berhasil keluar.');
    }
}
