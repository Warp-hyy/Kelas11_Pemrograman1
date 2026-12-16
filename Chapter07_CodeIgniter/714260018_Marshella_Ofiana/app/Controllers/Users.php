<?php

namespace App\Controllers;

use App\Models\UserRepository;

class Users extends BaseController
{
    public function index(): string
    {
        helper(['form', 'url']);

        return view('users/index', [
            'users'   => (new UserRepository())->findAll(),
            'errors'  => session()->getFlashdata('errors') ?? [],
            'message' => session()->getFlashdata('message'),
            'error'   => session()->getFlashdata('error'),
        ]);
    }

    public function save()
    {
        helper('url');
        $repository = new UserRepository();
        $id = (int) $this->request->getPost('id');
        $current = $id > 0 ? $repository->findById($id) : null;

        if ($id > 0 && $current === null) {
            return redirect()->to(site_url('users'))->with('error', 'Akun tidak ditemukan.');
        }

        $rules = [
            'name'  => 'required|max_length[100]',
            'email' => 'required|valid_email|max_length[190]',
            'role'  => 'required|in_list[admin,staff]',
        ];
        $password = (string) $this->request->getPost('password');

        if ($id === 0) {
            $rules['password'] = 'required|min_length[10]|max_length[72]';
        } elseif ($password !== '') {
            $rules['password'] = 'min_length[10]|max_length[72]';
        }

        if (! $this->validate($rules)) {
            return redirect()->to(site_url('users'))->withInput()->with('errors', $this->validator->getErrors());
        }

        if (strlen($password) > 72) {
            return redirect()->to(site_url('users'))->with('error', 'Kata sandi maksimal 72 byte.');
        }

        $email = strtolower(trim((string) $this->request->getPost('email')));

        if ($repository->emailExists($email, $id > 0 ? $id : null)) {
            return redirect()->to(site_url('users'))->with('error', 'Email sudah digunakan akun lain.');
        }

        $role = (string) $this->request->getPost('role');
        $authUser = session()->get('auth_user');

        if ($current !== null && $current['role'] === 'admin' && $role !== 'admin' && $repository->countAdmins() <= 1) {
            return redirect()->to(site_url('users'))->with('error', 'Minimal harus ada satu akun admin.');
        }

        $values = [
            'name'       => trim((string) $this->request->getPost('name')),
            'email'      => $email,
            'role'       => $role,
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($password !== '') {
            $values['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if ($current === null) {
            $values['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
            $values['created_at'] = date('Y-m-d H:i:s');
            $saved = $repository->insert($values);
        } else {
            $saved = $repository->update($id, $values);
        }

        if (! $saved) {
            return redirect()->to(site_url('users'))->with('error', 'Perubahan akun tidak tersimpan.');
        }

        if ((int) ($authUser['id'] ?? 0) === $id && $current !== null) {
            session()->set('auth_user', [
                'id'    => $id,
                'name'  => $values['name'],
                'email' => $values['email'],
                'role'  => $values['role'],
            ]);
        }

        return redirect()->to(site_url('users'))->with('message', 'Akun berhasil disimpan.');
    }

    public function delete()
    {
        helper('url');
        $id = (int) $this->request->getPost('id');
        $repository = new UserRepository();
        $user = $repository->findById($id);
        $authUser = session()->get('auth_user');

        if ($user === null) {
            return redirect()->to(site_url('users'))->with('error', 'Akun tidak ditemukan.');
        }

        if ((int) $authUser['id'] === $id) {
            return redirect()->to(site_url('users'))->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        if ($user['role'] === 'admin' && $repository->countAdmins() <= 1) {
            return redirect()->to(site_url('users'))->with('error', 'Minimal harus ada satu akun admin.');
        }

        if (! $repository->delete($id)) {
            return redirect()->to(site_url('users'))->with('error', 'Akun gagal dihapus.');
        }

        return redirect()->to(site_url('users'))->with('message', 'Akun berhasil dihapus.');
    }
}