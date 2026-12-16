<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('auth_logged_in')) {
            return redirect()->to('/kapal');
        }

        return view('auth/login');
    }

    public function attemptLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[8]',
        ];

        if (! $this->validateData($this->request->getPost(['email', 'password']), $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');
        $accounts = session()->get('auth_accounts') ?? [];

        $adminPasswordHash = session()->get('auth_admin_password_hash');
        $isAdmin = $email === $this->adminEmail()
            && ($adminPasswordHash
                ? password_verify($password, $adminPasswordHash)
                : $this->adminPassword() !== '' && hash_equals($this->adminPassword(), $password));
        $authenticated = $isAdmin;
        $authName = $isAdmin ? 'Administrator' : null;

        foreach ($accounts as $account) {
            if ($account['email'] === $this->adminEmail()) {
                continue;
            }

            if ($account['email'] === $email && password_verify($password, $account['password'])) {
                $authenticated = true;
                $authName = $account['name'] ?? explode('@', $email)[0];
                break;
            }
        }

        if (! $authenticated) {
            return redirect()->back()->withInput()->with('error', 'Email atau password tidak sesuai.');
        }

        session()->set([
            'auth_logged_in' => true,
            'auth_email'     => $email,
            'auth_name'      => $authName,
            'auth_role'      => $isAdmin ? 'admin' : 'user',
        ]);

        return redirect()->to('/kapal')->with('success', 'Berhasil masuk.');
    }

    public function signup()
    {
        if (session()->get('auth_logged_in')) {
            return redirect()->to('/kapal');
        }

        return view('auth/signup');
    }

    public function attemptSignup()
    {
        $data = $this->request->getPost(['name', 'email', 'password', 'password_confirm']);
        $rules = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email',
            'password'         => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validateData($data, $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $validated = $this->validator->getValidated();
        $email = strtolower(trim($validated['email']));
        $accounts = session()->get('auth_accounts') ?? [];

        if ($email === $this->adminEmail()) {
            return redirect()->back()->withInput()->with('error', 'Email admin sudah ditetapkan dan tidak dapat didaftarkan melalui formulir umum.');
        }

        foreach ($accounts as $account) {
            if ($account['email'] === $email) {
                return redirect()->back()->withInput()->with('error', 'Email tersebut sudah terdaftar.');
            }
        }

        $accounts[] = [
            'name'     => trim($validated['name']),
            'email'    => $email,
            'password' => password_hash($validated['password'], PASSWORD_DEFAULT),
        ];

        session()->set('auth_accounts', $accounts);

        return redirect()->to('/login')->with('success', 'Pendaftaran berhasil. Silakan masuk.');
    }

    public function logout()
    {
        session()->remove(['auth_logged_in', 'auth_email', 'auth_name', 'auth_role']);
        return redirect()->to('/login')->with('success', 'Anda telah keluar.');
    }

    public function profile()
    {
        return view('auth/profile', [
            'name'  => session()->get('auth_name'),
            'email' => session()->get('auth_email'),
            'role'  => session()->get('auth_role'),
        ]);
    }

    public function updateProfilePassword()
    {
        $data = $this->request->getPost(['current_password', 'password', 'password_confirm']);
        $rules = [
            'current_password' => 'required',
            'password'         => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validateData($data, $rules)) {
            return redirect()->to('/profil')->with('errors', $this->validator->getErrors());
        }

        $validated = $this->validator->getValidated();
        $email = session()->get('auth_email');
        $accounts = session()->get('auth_accounts') ?? [];
        $passwordMatches = false;
        $accountIndex = null;

        if ($email === $this->adminEmail()) {
            $adminPasswordHash = session()->get('auth_admin_password_hash');
            $passwordMatches = $adminPasswordHash
                ? password_verify($validated['current_password'], $adminPasswordHash)
                : $this->adminPassword() !== '' && hash_equals($this->adminPassword(), $validated['current_password']);
        } else {
            foreach ($accounts as $index => $account) {
                if ($account['email'] === $email) {
                    $accountIndex = $index;
                    $passwordMatches = password_verify($validated['current_password'], $account['password']);
                    break;
                }
            }
        }

        if (! $passwordMatches) {
            return redirect()->to('/profil')->with('error', 'Password saat ini tidak sesuai.');
        }

        $passwordHash = password_hash($validated['password'], PASSWORD_DEFAULT);

        if ($email === $this->adminEmail()) {
            session()->set('auth_admin_password_hash', $passwordHash);
        } elseif ($accountIndex !== null) {
            $accounts[$accountIndex]['password'] = $passwordHash;
            session()->set('auth_accounts', $accounts);
        } else {
            return redirect()->back()->with('error', 'Data akun tidak ditemukan.');
        }

        return redirect()->to('/profil')->with('success', 'Password berhasil diperbarui.');
    }

    private function adminEmail(): string
    {
        return 'ataya.mahardikamulyadi@gmail.com';
    }

    private function adminPassword(): string
    {
        return (string) env('AUTH_ADMIN_PASSWORD', '');
    }

}
