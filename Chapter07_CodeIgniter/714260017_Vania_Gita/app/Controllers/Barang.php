<?php

namespace App\Controllers;

use App\Models\BarangModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use RuntimeException;

class Barang extends BaseController
{
    public function index(): string
    {
        helper('url');
        helper('form');

        $items = (new BarangModel())->getAllBarang();

        return view('barang/index', [
            'items'       => $items,
            'totalStock'  => array_sum(array_column($items, 'stok')),
            'success'     => session()->getFlashdata('success'),
        ]);
    }

    public function createForm(): string
    {
        helper('url');
        helper('form');

        return view('barang/form', [
            'title'  => 'Tambah barang',
            'action' => site_url('barang'),
            'item'   => [
                'nama_barang' => '',
                'stok'        => '0',
                'harga'       => '0.00',
                'kategori'    => 'Umum',
            ],
            'errors' => [],
        ]);
    }

    public function create(): string|RedirectResponse
    {
        helper('url');
        helper('form');

        $name  = $this->request->getPost('nama_barang');
        $stock = $this->request->getPost('stok');
        $price = $this->request->getPost('harga');
        $category = $this->request->getPost('kategori');

        if (
            ! is_string($name)
            || ! is_string($stock)
            || ! is_string($price)
            || ! is_string($category)
        ) {
            return $this->renderForm('Tambah barang', site_url('barang'), [
                'nama_barang' => '',
                'stok'        => '0',
                'harga'       => '0.00',
                'kategori'    => 'Umum',
            ], ['Data formulir tidak valid.']);
        }

        $item = [
            'nama_barang' => $name,
            'stok'        => $stock,
            'harga'       => $price,
            'kategori'    => $category,
        ];

        if (! $this->validate($this->barangRules())) {
            return $this->renderForm(
                'Tambah barang',
                site_url('barang'),
                $item,
                array_values($this->validator->getErrors())
            );
        }

        $model = new BarangModel();
        if (! $model->createBarang(trim($name), (int) $stock, $price, trim($category))) {
            throw new RuntimeException('Gagal menyimpan barang ke database.');
        }

        session()->setFlashdata('success', 'Barang berhasil ditambahkan.');

        return redirect()->to(site_url('barang'));
    }

    public function edit(int $id): string
    {
        helper('url');
        helper('form');

        $item = $this->findBarangOrFail($id);

        return view('barang/form', [
            'title'  => 'Ubah barang',
            'action' => site_url('barang/' . $id),
            'item'   => $item,
            'errors' => [],
        ]);
    }

    public function update(int $id): string|RedirectResponse
    {
        helper('url');
        helper('form');

        $item  = $this->findBarangOrFail($id);
        $name  = $this->request->getPost('nama_barang');
        $stock = $this->request->getPost('stok');
        $price = $this->request->getPost('harga');
        $category = $this->request->getPost('kategori');

        if (
            ! is_string($name)
            || ! is_string($stock)
            || ! is_string($price)
            || ! is_string($category)
        ) {
            return $this->renderForm(
                'Ubah barang',
                site_url('barang/' . $id),
                $item,
                ['Data formulir tidak valid.']
            );
        }

        $formItem = [
            'id'          => $id,
            'nama_barang' => $name,
            'stok'        => $stock,
            'harga'       => $price,
            'kategori'    => $category,
        ];

        if (! $this->validate($this->barangRules())) {
            return $this->renderForm(
                'Ubah barang',
                site_url('barang/' . $id),
                $formItem,
                array_values($this->validator->getErrors())
            );
        }

        if (! (new BarangModel())->updateBarang($id, trim($name), (int) $stock, $price, trim($category))) {
            throw new RuntimeException('Gagal memperbarui barang di database.');
        }

        session()->setFlashdata('success', 'Data barang berhasil diperbarui.');

        return redirect()->to(site_url('barang'));
    }

    public function delete(int $id): RedirectResponse
    {
        helper('url');

        $this->findBarangOrFail($id);

        if (! (new BarangModel())->deleteBarang($id)) {
            throw new RuntimeException('Gagal menghapus barang dari database.');
        }

        session()->setFlashdata('success', 'Barang berhasil dihapus.');

        return redirect()->to(site_url('barang'));
    }

    private function barangRules(): array
    {
        return [
            'nama_barang' => 'required|max_length[60]',
            'stok'        => 'required|integer|greater_than_equal_to[0]',
            'harga'       => 'required|decimal|max_length[16]|greater_than_equal_to[0]',
            'kategori'    => 'required|max_length[100]',
        ];
    }

    private function findBarangOrFail(int $id): array
    {
        $item = (new BarangModel())->getBarang($id);

        if ($item === null) {
            throw PageNotFoundException::forPageNotFound('Barang tidak ditemukan.');
        }

        return $item;
    }

    private function renderForm(string $title, string $action, array $item, array $errors): string
    {
        return view('barang/form', [
            'title'  => $title,
            'action' => $action,
            'item'   => $item,
            'errors' => $errors,
        ]);
    }
}
