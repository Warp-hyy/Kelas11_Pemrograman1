<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Mahasiswa extends BaseController
{
    public function index(): string
    {
        $mahasiswa = model(MahasiswaModel::class)
            ->orderBy('nim', 'ASC')
            ->findAll();

        return view('mahasiswa/index', ['mahasiswa' => $mahasiswa]);
    }

    public function new(): string
    {
        return view('mahasiswa/form', ['mahasiswa' => null]);
    }

    public function create()
    {
        $rules = [
            'nim'             => 'required|integer|greater_than[0]|less_than_equal_to[2147483647]|is_unique[tb_mahasiswa.nim]',
            'nama_mahasiswa'  => 'required|max_length[100]',
            'kelas'           => 'required|max_length[50]',
            'prodi'           => 'required|max_length[50]',
            'keterangan'      => 'required|max_length[100]',
            'id_matkul'       => 'required|max_length[50]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $mahasiswa = model(MahasiswaModel::class);
        if ($mahasiswa->insert([
            'nim'            => $this->request->getPost('nim'),
            'nama_mahasiswa' => $this->request->getPost('nama_mahasiswa'),
            'kelas'          => $this->request->getPost('kelas'),
            'prodi'          => $this->request->getPost('prodi'),
            'keterangan'     => $this->request->getPost('keterangan'),
            'id_matkul'      => $this->request->getPost('id_matkul'),
        ]) === false) {
            return redirect()->back()->withInput()->with('error', 'Data mahasiswa gagal ditambahkan.');
        }

        return redirect()->to(site_url('mahasiswa'))->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit(int $nim): string
    {
        $mahasiswa = model(MahasiswaModel::class)->find($nim);

        if ($mahasiswa === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data mahasiswa tidak ditemukan.');
        }

        return view('mahasiswa/form', ['mahasiswa' => $mahasiswa]);
    }

    public function update(int $nim)
    {
        $model = model(MahasiswaModel::class);
        $mahasiswa = $model->find($nim);

        if ($mahasiswa === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data mahasiswa tidak ditemukan.');
        }

        $rules = [
            'nama_mahasiswa' => 'required|max_length[100]',
            'kelas'          => 'required|max_length[50]',
            'prodi'          => 'required|max_length[50]',
            'keterangan'     => 'required|max_length[100]',
            'id_matkul'      => 'required|max_length[50]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if (! $model->update($nim, [
            'nama_mahasiswa' => $this->request->getPost('nama_mahasiswa'),
            'kelas'          => $this->request->getPost('kelas'),
            'prodi'          => $this->request->getPost('prodi'),
            'keterangan'     => $this->request->getPost('keterangan'),
            'id_matkul'      => $this->request->getPost('id_matkul'),
        ])) {
            return redirect()->back()->withInput()->with('error', 'Data mahasiswa gagal diperbarui.');
        }

        return redirect()->to(site_url('mahasiswa'))->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function delete(int $nim)
    {
        $model = model(MahasiswaModel::class);

        if ($model->find($nim) === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Data mahasiswa tidak ditemukan.');
        }

        if (! $model->delete($nim)) {
            return redirect()->to(site_url('mahasiswa'))->with('error', 'Data mahasiswa gagal dihapus.');
        }

        return redirect()->to(site_url('mahasiswa'))->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
