<?php

namespace App\Controllers;

use App\Models\BarangModel;

class Barang extends BaseController
{
    private BarangModel $barangModel;

    public function __construct()
    {
        $this->barangModel = new BarangModel();
    }

    public function index()
    {
        $keyword = trim((string) $this->request->getGet('q'));
        $builder = $this->barangModel;

        if ($keyword !== '') {
            $builder = $builder
                ->like('kode', $keyword)
                ->orLike('nama', $keyword)
                ->orLike('kategori', $keyword);
        }

        return view('barang/index', [
            'barang' => $builder->orderBy('created_at', 'DESC')->findAll(),
            'keyword' => $keyword,
        ]);
    }

    public function new()
    {
        return view('barang/form', [
            'title' => 'Tambah Barang',
            'barang' => null,
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function create()
    {
        $data = $this->request->getPost([
            'kode',
            'nama',
            'kategori',
            'stok',
            'satuan',
            'harga',
            'deskripsi',
        ]);

        if (! $this->barangModel->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->barangModel->errors());
        }

        return redirect()->to('/barang')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $barang = $this->barangModel->find($id);

        if (! $barang) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Barang tidak ditemukan.');
        }

        return view('barang/form', [
            'title' => 'Edit Barang',
            'barang' => $barang,
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function update(int $id)
    {
        $barang = $this->barangModel->find($id);

        if (! $barang) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Barang tidak ditemukan.');
        }

        $data = $this->request->getPost([
            'kode',
            'nama',
            'kategori',
            'stok',
            'satuan',
            'harga',
            'deskripsi',
        ]);
        $data['id'] = $id;

        if (! $this->barangModel->update($id, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->barangModel->errors());
        }

        return redirect()->to('/barang')->with('success', 'Barang berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        if (! $this->barangModel->find($id)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Barang tidak ditemukan.');
        }

        $this->barangModel->delete($id);

        return redirect()->to('/barang')->with('success', 'Barang berhasil dihapus.');
    }
}
