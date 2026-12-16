<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Mahasiswa extends BaseController
{
    private MahasiswaModel $mahasiswaModel;

    public function __construct()
    {
        $this->mahasiswaModel = new MahasiswaModel();
    }

    public function index(): string
    {
        $query = trim((string) $this->request->getGet('q'));

        if ($query !== '') {
            $this->mahasiswaModel
                ->groupStart()
                ->like('nim', $query)
                ->orLike('nama_mahasiswa', $query)
                ->orLike('kelas', $query)
                ->orLike('prodi', $query)
                ->orLike('id_matkul', $query)
                ->groupEnd();
        }

        return view('mahasiswa/index', [
            'mahasiswas' => $this->mahasiswaModel->orderBy('nim', 'ASC')->paginate(10),
            'pager'      => $this->mahasiswaModel->pager,
            'query'      => $query,
            'total'      => $this->mahasiswaModel->countAll(),
        ]);
    }

    public function create(): string
    {
        return view('mahasiswa/form', [
            'title'      => 'Tambah Mahasiswa',
            'action'     => site_url('mahasiswa/simpan'),
            'mahasiswa'  => [],
            'isEdit'     => false,
            'validation' => service('validation'),
        ]);
    }

    public function store()
    {
        $rules = [
            'nim'            => 'required|integer|max_length[10]|is_unique[tb_mahasiswa.nim]',
            'nama_mahasiswa' => 'required|max_length[255]',
            'kelas'          => 'required|max_length[10]',
            'prodi'          => 'required|max_length[255]',
            'keterangan'     => 'required|max_length[255]',
            'id_matkul'      => 'required|max_length[15]',
        ];

        if (! $this->validate($rules)) {
            return view('mahasiswa/form', [
                'title'      => 'Tambah Mahasiswa',
                'action'     => site_url('mahasiswa/simpan'),
                'mahasiswa'  => [],
                'isEdit'     => false,
                'validation' => $this->validator,
            ]);
        }

        $this->mahasiswaModel->insert($this->formData(true));

        return redirect()->to(site_url('mahasiswa'))->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit(int $nim): string
    {
        $mahasiswa = $this->findMahasiswa($nim);

        return view('mahasiswa/form', [
            'title'      => 'Edit Mahasiswa',
            'action'     => site_url('mahasiswa/' . $nim . '/update'),
            'mahasiswa'  => $mahasiswa,
            'isEdit'     => true,
            'validation' => service('validation'),
        ]);
    }

    public function update(int $nim)
    {
        $mahasiswa = $this->findMahasiswa($nim);
        $rules = [
            'nama_mahasiswa' => 'required|max_length[255]',
            'kelas'          => 'required|max_length[10]',
            'prodi'          => 'required|max_length[255]',
            'keterangan'     => 'required|max_length[255]',
            'id_matkul'      => 'required|max_length[15]',
        ];

        if (! $this->validate($rules)) {
            return view('mahasiswa/form', [
                'title'      => 'Edit Mahasiswa',
                'action'     => site_url('mahasiswa/' . $nim . '/update'),
                'mahasiswa'  => $mahasiswa,
                'isEdit'     => true,
                'validation' => $this->validator,
            ]);
        }

        $this->mahasiswaModel->update($nim, $this->formData());

        return redirect()->to(site_url('mahasiswa'))->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function delete(int $nim)
    {
        $this->findMahasiswa($nim);
        $this->mahasiswaModel->delete($nim);

        return redirect()->to(site_url('mahasiswa'))->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    private function findMahasiswa(int $nim): array
    {
        $mahasiswa = $this->mahasiswaModel->find($nim);

        if ($mahasiswa === null) {
            throw PageNotFoundException::forPageNotFound('Data mahasiswa tidak ditemukan.');
        }

        return $mahasiswa;
    }

    private function formData(bool $includeNim = false): array
    {
        $data = [
            'nama_mahasiswa' => trim((string) $this->request->getPost('nama_mahasiswa')),
            'kelas'          => trim((string) $this->request->getPost('kelas')),
            'prodi'          => trim((string) $this->request->getPost('prodi')),
            'keterangan'     => trim((string) $this->request->getPost('keterangan')),
            'id_matkul'      => trim((string) $this->request->getPost('id_matkul')),
        ];

        if ($includeNim) {
            $data['nim'] = (int) $this->request->getPost('nim');
        }

        return $data;
    }
}
