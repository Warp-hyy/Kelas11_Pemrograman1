<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Auth extends Controller
{
    // Tampilkan halaman login
    public function login()
    {
        // Jika sudah login, redirect ke dashboard
        // if (session()->get('logged_in')) {
        //     return redirect()->to('/dashboard');
        // }
        
        return view('auth/login');
    }

    // Proses login
    public function authenticate()
    {
        $validation = \Config\Services::validation();
        
        $rules = [
            'username' => 'required',
            'password' => 'required|min_length[6]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Username dan password harus diisi dengan benar');
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();
        $user = $userModel->verifyLogin($username, $password);

        if (!$user) {
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Username atau password salah');
        }

        // Set session
        $sessionData = [
            'user_id' => $user['id'],
            'username' => $user['username'],
            'email' => $user['email'],
            'full_name' => $user['full_name'],
            'logged_in' => true
        ];

        session()->set($sessionData);
        log_message('error', 'Auth session set: ' . print_r($sessionData, true));
        log_message('error', 'Auth session ID: ' . session()->session_id);

        return redirect()->to('/dashboard')
                        ->with('success', 'Selamat datang, ' . $user['full_name'] . '!');
    }

    // Tampilkan halaman register
    public function register()
    {
        // Jika sudah login, redirect ke dashboard
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        
        return view('auth/register');
    }

    // Proses register
    public function doRegister()
    {
        $rules = [
            'full_name' => 'required|min_length[3]|max_length[100]',
            'username' => 'required|min_length[3]|max_length[50]|alpha_numeric',
            'email' => 'required|valid_email',
            'password' => 'required|min_length[6]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Data tidak valid. Periksa kembali form Anda.');
        }

        $userModel = new UserModel();

        // Cek username sudah dipakai
        if ($userModel->isUsernameExists($this->request->getPost('username'))) {
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Username sudah digunakan. Pilih username lain.');
        }

        // Cek email sudah dipakai
        if ($userModel->isEmailExists($this->request->getPost('email'))) {
            return redirect()->back()
                            ->withInput()
                            ->with('error', 'Email sudah terdaftar. Gunakan email lain.');
        }

        // Simpan user baru
        $data = [
            'full_name' => $this->request->getPost('full_name'),
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)
        ];

        $userModel->insert($data);

        return redirect()->to('/login')
                        ->with('success', 'Registrasi berhasil! Silakan login dengan akun Anda.');
    }

    // Logout
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')
                        ->with('success', 'Anda telah berhasil logout.');
    }
}
