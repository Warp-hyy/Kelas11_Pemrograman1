<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    public function login(): string|RedirectResponse
    {
        helper('url');
        helper('form');

        if (session()->has('user_id')) {
            return redirect()->to(site_url('dashboard'));
        }

        return view('auth/login', [
            'setupAvailable' => $this->isSetupAvailable(),
            'notice'         => session()->getFlashdata('notice'),
        ]);
    }

    public function authenticate(): string|RedirectResponse
    {
        helper('url');
        helper('form');

        $emailInput    = $this->request->getPost('email');
        $passwordInput = $this->request->getPost('password');

        if (! is_string($emailInput) || ! is_string($passwordInput)) {
            return view('auth/login', [
                'notice'         => 'Data formulir tidak valid.',
                'setupAvailable' => $this->isSetupAvailable(),
            ]);
        }

        $rules = [
            'email'    => 'required|valid_email|max_length[254]',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return view('auth/login', [
                'errors'         => $this->validator->getErrors(),
                'setupAvailable' => $this->isSetupAvailable(),
                'email'          => $emailInput,
            ]);
        }

        $email = strtolower(trim($emailInput));
        $user  = (new UserModel())->where('email', $email)->first();

        if (
            ! is_array($user)
            || (int) $user['is_active'] !== 1
            || ! password_verify($passwordInput, $user['password_hash'])
        ) {
            return view('auth/login', [
                'notice'         => 'Email atau kata sandi tidak sesuai.',
                'setupAvailable' => $this->isSetupAvailable(),
                'email'          => $email,
            ]);
        }

        $intendedPath = session()->get('intended_path');
        session()->remove('intended_path');
        session()->regenerate(true);
        session()->set([
            'user_id'    => (int) $user['id'],
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
        ]);

        if (
            is_string($intendedPath)
            && preg_match('/\A(?:dashboard|barang(?:\/tambah|\/\d+(?:\/edit)?)?)\z/', $intendedPath) === 1
        ) {
            return redirect()->to(site_url($intendedPath));
        }

        return redirect()->to(site_url('dashboard'));
    }

    public function setup(): string|RedirectResponse
    {
        helper('url');
        helper('form');

        if (! $this->isSetupAvailable()) {
            session()->setFlashdata('notice', 'Akun awal sudah dibuat. Silakan masuk.');

            return redirect()->to(site_url('login'));
        }

        return view('auth/setup');
    }

    public function createFirstUser(): string|RedirectResponse
    {
        helper('url');
        helper('form');

        if (! $this->isSetupAvailable()) {
            session()->setFlashdata('notice', 'Akun awal sudah dibuat. Silakan masuk.');

            return redirect()->to(site_url('login'));
        }

        $nameInput            = $this->request->getPost('name');
        $emailInput           = $this->request->getPost('email');
        $passwordInput        = $this->request->getPost('password');
        $passwordConfirmInput = $this->request->getPost('password_confirm');

        if (
            ! is_string($nameInput)
            || ! is_string($emailInput)
            || ! is_string($passwordInput)
            || ! is_string($passwordConfirmInput)
        ) {
            return view('auth/setup', [
                'errors' => ['Data formulir tidak valid.'],
            ]);
        }

        $rules = [
            'name'             => 'required|min_length[2]|max_length[100]',
            'email'            => 'required|valid_email|max_length[254]|is_unique[users.email]',
            'password'         => 'required|min_length[12]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return view('auth/setup', [
                'errors' => $this->validator->getErrors(),
                'name'   => $nameInput,
                'email'  => $emailInput,
            ]);
        }

        $name     = trim($nameInput);
        $email    = strtolower(trim($emailInput));
        $model    = new UserModel();
        $userId = $model->insert([
            'name'          => $name,
            'email'         => $email,
            'password_hash' => password_hash($passwordInput, PASSWORD_DEFAULT),
            'is_active'     => 1,
        ], true);

        if (! $userId) {
            return view('auth/setup', [
                'errors' => $model->errors(),
                'name'   => $name,
                'email'  => $email,
            ]);
        }

        session()->regenerate(true);
        session()->set([
            'user_id'    => (int) $userId,
            'user_name'  => $name,
            'user_email' => $email,
        ]);

        return redirect()->to(site_url('dashboard'));
    }

    public function logout(): RedirectResponse
    {
        helper('url');
        session()->destroy();

        return redirect()->to(site_url('login'));
    }

    private function isSetupAvailable(): bool
    {
        return (new UserModel())->countAllResults() === 0;
    }
}
