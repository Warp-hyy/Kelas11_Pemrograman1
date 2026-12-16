<?php

namespace App\Controllers;

use App\Models\PenggunaModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class Pengguna extends BaseController
{
    public function index(): string
    {
        $pengguna = model(PenggunaModel::class);

        return view('pengguna/index', [
            'rows'  => $pengguna->orderBy('id_pengguna', 'DESC')->paginate(15),
            'pager' => $pengguna->pager,
        ]);
    }

    public function createForm(): string
    {
        return view('pengguna/form', [
            'pengguna' => null,
            'action'   => site_url('pengguna'),
            'isEdit'   => false,
        ]);
    }

    public function create(): RedirectResponse
    {
        $rules = $this->rules();
        $rules['password'] = 'required|min_length[8]|max_length[72]';

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data             = $this->formData();
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

        model(PenggunaModel::class)->insert($data);

        return redirect()->to(site_url('pengguna'))->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        $pengguna = model(PenggunaModel::class)->find($id);

        if ($pengguna === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('pengguna/form', [
            'pengguna' => $pengguna,
            'action'   => site_url('pengguna/' . $id),
            'isEdit'   => true,
        ]);
    }

    public function update(int $id): RedirectResponse
    {
        $model    = model(PenggunaModel::class);
        $pengguna = $model->find($id);

        if ($pengguna === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        if (! $this->validate($this->rules($id))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->formData();

        if ($data['password'] === '') {
            unset($data['password']);
        } else {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        $model->update($id, $data);

        return redirect()->to(site_url('pengguna'))->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function delete(int $id): RedirectResponse
    {
        $model = model(PenggunaModel::class);

        if ($model->find($id) === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $model->delete($id);

        return redirect()->to(site_url('pengguna'))->with('success', 'Pengguna berhasil dihapus.');
    }

    /**
     * @return array<string, string>
     */
    private function rules(?int $id = null): array
    {
        $emailRule = 'required|valid_email|max_length[60]';
        $emailRule .= $id === null
            ? '|is_unique[tb_pengguna.email]'
            : '|is_unique[tb_pengguna.email,id_pengguna,' . $id . ']';

        return [
            'nama_pengguna' => 'required|max_length[60]',
            'email'         => $emailRule,
            'password'      => 'permit_empty|min_length[8]|max_length[72]',
            'role'          => 'required|max_length[60]',
            'id_kamar'      => 'required|integer|greater_than_equal_to[0]',
            'id_transaksi'  => 'required|integer|greater_than_equal_to[0]',
            'id_scan'       => 'required|integer|greater_than_equal_to[0]',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function formData(): array
    {
        $post = $this->request->getPost([
            'nama_pengguna',
            'email',
            'password',
            'role',
            'id_kamar',
            'id_transaksi',
            'id_scan',
        ]);

        return $post ?? [];
    }
}
