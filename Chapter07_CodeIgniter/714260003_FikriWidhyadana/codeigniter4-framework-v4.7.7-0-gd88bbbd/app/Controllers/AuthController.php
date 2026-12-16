<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function loginForm()
    {
        if (session()->get('user_id') !== null) {
            return redirect()->to(site_url('mahasiswa'));
        }

        return view('auth/form', ['mode' => 'login']);
    }

    public function registerForm()
    {
        if (session()->get('user_id') !== null) {
            return redirect()->to(site_url('mahasiswa'));
        }

        return view('auth/form', ['mode' => 'register']);
    }

    public function login()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');
        $rules = [
            'email'    => 'required|valid_email|max_length[254]',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('login'))
                ->with('errors', $this->validator->getErrors())
                ->with('oldEmail', $email);
        }

        $user = model(UserModel::class)->where('email', $email)->first();

        if ($user === null || ! password_verify($password, $user['password_hash'])) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Email atau kata sandi salah.')
                ->with('oldEmail', $email);
        }

        $session = session();
        $session->regenerate(true);
        $session->set([
            'user_id'   => (int) $user['id'],
            'user_name' => $user['name'],
        ]);

        return redirect()->to(site_url('mahasiswa'));
    }

    public function register()
    {
        $name = trim((string) $this->request->getPost('name'));
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');
        $rules = [
            'name'     => 'required|max_length[100]',
            'email'    => 'required|valid_email|max_length[254]|is_unique[users.email]',
            'password' => 'required|min_length[8]|max_length[72]',
        ];
        $isValid = $this->validate($rules);
        $errors = $isValid ? [] : $this->validator->getErrors();

        if ($name === '') {
            $errors['name'] = 'Nama wajib diisi.';
        }

        if (strlen($password) > 72) {
            $errors['password'] = 'Kata sandi tidak boleh lebih dari 72 byte.';
        }

        if ($errors !== []) {
            return redirect()->to(site_url('register'))
                ->with('errors', $errors)
                ->with('oldName', $name)
                ->with('oldEmail', $email);
        }

        $userId = model(UserModel::class)->insert([
            'name'          => $name,
            'email'         => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ], true);

        if ($userId === false) {
            return redirect()->to(site_url('register'))
                ->with('error', 'Pendaftaran gagal. Silakan coba lagi.')
                ->with('oldName', $name)
                ->with('oldEmail', $email);
        }

        $session = session();
        $session->regenerate(true);
        $session->set([
            'user_id'   => (int) $userId,
            'user_name' => $name,
        ]);

        return redirect()->to(site_url('mahasiswa'));
    }

    public function forgotPasswordForm()
    {
        if (session()->get('user_id') !== null) {
            return redirect()->to(site_url('mahasiswa'));
        }

        return view('auth/form', ['mode' => 'forgot']);
    }

    public function forgotPassword()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');
        $passwordConfirmation = (string) $this->request->getPost('password_confirmation');

        $rules = [
            'email'    => 'required|valid_email|max_length[254]',
            'password' => 'required|min_length[8]|max_length[72]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('forgot-password'))
                ->with('errors', $this->validator->getErrors())
                ->with('oldEmail', $email);
        }

        if ($password !== $passwordConfirmation) {
            return redirect()->to(site_url('forgot-password'))
                ->with('errors', ['password_confirmation' => 'Konfirmasi kata sandi tidak cocok.'])
                ->with('oldEmail', $email);
        }

        $userModel = model(UserModel::class);
        $user = $userModel->where('email', $email)->first();

        if ($user === null) {
            return redirect()->to(site_url('forgot-password'))
                ->with('error', 'Email tidak ditemukan.')
                ->with('oldEmail', $email);
        }

        $userModel->update($user['id'], [
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);

        return redirect()->to(site_url('login'))
            ->with('success', 'Kata sandi berhasil diperbarui. Silakan masuk.');
    }

    public function logout()
    {
        $session = session();
        $session->remove(['user_id', 'user_name']);
        $session->regenerate(true);

        return redirect()->to(site_url())->with('success', 'Anda berhasil keluar.');
    }
}
