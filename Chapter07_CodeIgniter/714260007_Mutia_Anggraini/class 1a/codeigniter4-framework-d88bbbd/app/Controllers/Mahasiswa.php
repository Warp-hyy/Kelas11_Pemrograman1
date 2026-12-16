<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Mahasiswa extends BaseController
{
    protected MahasiswaModel $mahasiswaModel;

    public function __construct()
    {
        helper('url');
        $this->mahasiswaModel = new MahasiswaModel();
    }

    public function index()
    {
        return view('mahasiswa/index', [
            'mahasiswa' => $this->mahasiswaModel->orderBy('nim', 'ASC')->findAll(),
        ]);
    }

    public function tambah()
    {
        return view('mahasiswa/tambah');
    }

    public function simpan()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->formData();
        if ($this->mahasiswaModel->find($data['nim']) !== null) {
            return redirect()->back()->withInput()->with('errors', [
                'nim' => 'NIM sudah terdaftar.',
            ]);
        }

        if ($this->mahasiswaModel->insert($data) === false) {
            return redirect()->back()->withInput()->with('error', 'Data mahasiswa gagal disimpan. Periksa kembali data dan koneksi database.');
        }

        return redirect()->to(site_url('mahasiswa'))->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit($nim)
    {
        $mahasiswa = $this->mahasiswaModel->find($nim);
        if ($mahasiswa === null) {
            throw PageNotFoundException::forPageNotFound('Data mahasiswa tidak ditemukan.');
        }

        return view('mahasiswa/edit', ['mhs' => $mahasiswa]);
    }

    public function update($nim)
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if ($this->mahasiswaModel->find($nim) === null) {
            throw PageNotFoundException::forPageNotFound('Data mahasiswa tidak ditemukan.');
        }

        $data = $this->formData();
        if ($data['nim'] !== $nim && $this->mahasiswaModel->find($data['nim']) !== null) {
            return redirect()->back()->withInput()->with('errors', [
                'nim' => 'NIM sudah digunakan oleh mahasiswa lain.',
            ]);
        }

        unset($data['nim']);
        if (! $this->mahasiswaModel->update($nim, $data)) {
            return redirect()->back()->withInput()->with('error', 'Data mahasiswa gagal diperbarui. Periksa kembali data dan koneksi database.');
        }

        return redirect()->to(site_url('mahasiswa'))->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function hapus($nim)
    {
        if ($this->mahasiswaModel->find($nim) === null) {
            throw PageNotFoundException::forPageNotFound('Data mahasiswa tidak ditemukan.');
        }

        if (! $this->mahasiswaModel->delete($nim)) {
            return redirect()->to(site_url('mahasiswa'))->with('error', 'Data mahasiswa gagal dihapus.');
        }

        return redirect()->to(site_url('mahasiswa'))->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    /**
     * @return array<string, string>
     */
    private function rules(): array
    {
        return [
            'nim'            => 'required',
            'nama_mahasiswa' => 'required',
            'kelas'          => 'required',
            'prodi'          => 'required',
            'keterangan'     => 'permit_empty',
            'id_matkul'      => 'required',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function formData(): array
    {
        return [
            'nim'            => trim((string) $this->request->getPost('nim')),
            'nama_mahasiswa' => trim((string) $this->request->getPost('nama_mahasiswa')),
            'kelas'          => trim((string) $this->request->getPost('kelas')),
            'prodi'          => trim((string) $this->request->getPost('prodi')),
            'keterangan'     => trim((string) $this->request->getPost('keterangan')),
            'id_matkul'      => trim((string) $this->request->getPost('id_matkul')),
        ];
    }
}