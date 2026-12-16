<?php

namespace App\Controllers;

use App\Models\PenggunaModel;

class Pengguna extends BaseController
{
    private PenggunaModel $pengguna;

    public function __construct()
    {
        $this->pengguna = new PenggunaModel();
    }

    public function index(): string
    {
        $search = trim((string) $this->request->getGet('q'));

        $builder = $this->pengguna;
        if ($search !== '') {
            $builder = $builder
                ->like('nama_pengguna', $search)
                ->orLike('email', $search)
                ->orLike('role', $search);
        }

        return view('pengguna/index', [
            'pengguna' => $builder->orderBy('id_pengguna', 'DESC')->findAll(),
            'search'   => $search,
        ]);
    }

    public function create(): string
    {
        return view('pengguna/form', [
            'pengguna' => null,
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_pengguna' => 'required|max_length[60]',
            'email'         => 'required|valid_email|max_length[60]|is_unique[tb_pengguna.email]',
            'password'      => 'required|min_length[6]|max_length[60]',
            'role'          => 'required|max_length[60]',
            'id_kamar'      => 'permit_empty|integer',
            'id_transaksi'  => 'permit_empty|integer',
            'id_scan'       => 'permit_empty|integer',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->pengguna->insert([
            'nama_pengguna' => $this->request->getPost('nama_pengguna'),
            'email'         => $this->request->getPost('email'),
            'password'      => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'          => $this->request->getPost('role'),
            'id_kamar'      => $this->request->getPost('id_kamar') ?: 0,
            'id_transaksi'  => $this->request->getPost('id_transaksi') ?: 0,
            'id_scan'       => $this->request->getPost('id_scan') ?: 0,
        ]);

        return redirect()->to('/pengguna')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        $pengguna = $this->pengguna->find($id);
        if ($pengguna === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('pengguna/form', [
            'pengguna' => $pengguna,
        ]);
    }

    public function update(int $id)
    {
        $pengguna = $this->pengguna->find($id);
        if ($pengguna === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'nama_pengguna' => 'required|max_length[60]',
            'email'         => "required|valid_email|max_length[60]|is_unique[tb_pengguna.email,id_pengguna,{$id}]",
            'password'      => 'permit_empty|min_length[6]|max_length[60]',
            'role'          => 'required|max_length[60]',
            'id_kamar'      => 'permit_empty|integer',
            'id_transaksi'  => 'permit_empty|integer',
            'id_scan'       => 'permit_empty|integer',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'nama_pengguna' => $this->request->getPost('nama_pengguna'),
            'email'         => $this->request->getPost('email'),
            'role'          => $this->request->getPost('role'),
            'id_kamar'      => $this->request->getPost('id_kamar') ?: 0,
            'id_transaksi'  => $this->request->getPost('id_transaksi') ?: 0,
            'id_scan'       => $this->request->getPost('id_scan') ?: 0,
        ];

        $password = trim((string) $this->request->getPost('password'));
        if ($password !== '') {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->pengguna->update($id, $data);

        return redirect()->to('/pengguna')->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        if (! $this->pengguna->find($id)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->pengguna->delete($id);
        return redirect()->to('/pengguna')->with('success', 'Pengguna berhasil dihapus.');
    }
}
