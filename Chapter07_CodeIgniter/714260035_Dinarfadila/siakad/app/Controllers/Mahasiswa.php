<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Mahasiswa extends BaseController
{
    private const FIELDS = [
        'nim',
        'nama_mahasiswa',
        'kelas',
        'prodi',
        'keterangan',
        'id_matkul',
    ];

    public function index(): string
    {
        $model   = new MahasiswaModel();
        $keyword = trim((string) $this->request->getGet('q'));

        if ($keyword !== '') {
            $model
                ->groupStart()
                ->like('nim', $keyword)
                ->orLike('nama_mahasiswa', $keyword)
                ->orLike('kelas', $keyword)
                ->orLike('prodi', $keyword)
                ->orLike('id_matkul', $keyword)
                ->groupEnd();
        }

        return view('mahasiswa/index', [
            'mahasiswa'      => $model->orderBy('nim', 'ASC')->paginate(10, 'mahasiswa'),
            'pager'          => $model->pager,
            'keyword'        => $keyword,
            'totalMahasiswa' => (new MahasiswaModel())->countAll(),
        ]);
    }

    public function create(): string
    {
        helper('form');

        return view('mahasiswa/form', [
            'title'     => 'Tambah Mahasiswa',
            'action'    => site_url('mahasiswa'),
            'student'   => [],
            'errors'    => session()->getFlashdata('errors') ?? [],
            'formTitle' => 'Tambah data mahasiswa',
        ]);
    }

    public function store()
    {
        $data = $this->request->getPost(self::FIELDS) ?? [];
        $validation = service('validation');
        $validation->setRules($this->rules(), $this->messages());

        if (! $validation->run($data)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $model = new MahasiswaModel();
        if ($model->insert($data) === false) {
            return redirect()->back()->withInput()->with('error', 'Data mahasiswa gagal disimpan.');
        }

        return redirect()->to(site_url('mahasiswa'))->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit(int $nim): string
    {
        helper('form');
        $student = (new MahasiswaModel())->find($nim);

        if ($student === null) {
            throw PageNotFoundException::forPageNotFound('Data mahasiswa tidak ditemukan.');
        }

        return view('mahasiswa/form', [
            'title'     => 'Edit Mahasiswa',
            'action'    => site_url('mahasiswa/' . $nim),
            'student'   => $student,
            'errors'    => session()->getFlashdata('errors') ?? [],
            'formTitle' => 'Edit data mahasiswa',
        ]);
    }

    public function update(int $nim)
    {
        $model = new MahasiswaModel();
        if ($model->find($nim) === null) {
            throw PageNotFoundException::forPageNotFound('Data mahasiswa tidak ditemukan.');
        }

        $data = $this->request->getPost(self::FIELDS) ?? [];
        $validation = service('validation');
        $validation->setRules($this->rules($nim), $this->messages());

        if (! $validation->run($data)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        if ($model->update($nim, $data) === false) {
            return redirect()->back()->withInput()->with('error', 'Data mahasiswa gagal diperbarui.');
        }

        return redirect()->to(site_url('mahasiswa'))->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function delete(int $nim)
    {
        $model = new MahasiswaModel();
        if ($model->find($nim) === null) {
            throw PageNotFoundException::forPageNotFound('Data mahasiswa tidak ditemukan.');
        }

        if ($model->delete($nim) === false) {
            return redirect()->to(site_url('mahasiswa'))->with('error', 'Data mahasiswa gagal dihapus.');
        }

        return redirect()->to(site_url('mahasiswa'))->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    private function rules(?int $currentNim = null): array
    {
        $nimRule = 'required|integer|greater_than[0]|less_than_equal_to[2147483647]|is_unique[mahasiswa.nim';
        if ($currentNim !== null) {
            $nimRule .= ',nim,' . $currentNim;
        }
        $nimRule .= ']';

        return [
            'nim'            => ['label' => 'NIM', 'rules' => $nimRule],
            'nama_mahasiswa' => ['label' => 'Nama mahasiswa', 'rules' => 'required|max_length[30]'],
            'kelas'          => ['label' => 'Kelas', 'rules' => 'required|max_length[30]'],
            'prodi'          => ['label' => 'Program studi', 'rules' => 'required|max_length[30]'],
            'keterangan'     => ['label' => 'Keterangan', 'rules' => 'required|max_length[50]'],
            'id_matkul'      => ['label' => 'ID mata kuliah', 'rules' => 'required|max_length[30]'],
        ];
    }

    private function messages(): array
    {
        return [
            'nim' => [
                'integer'             => '{field} harus berupa angka.',
                'greater_than'        => '{field} harus lebih besar dari 0.',
                'less_than_equal_to'  => '{field} melebihi batas kolom database.',
                'is_unique'           => '{field} sudah terdaftar.',
            ],
            'nama_mahasiswa' => ['max_length' => '{field} maksimal 30 karakter.'],
            'kelas'          => ['max_length' => '{field} maksimal 30 karakter.'],
            'prodi'          => ['max_length' => '{field} maksimal 30 karakter.'],
            'keterangan'     => ['max_length' => '{field} maksimal 50 karakter.'],
            'id_matkul'      => ['max_length' => '{field} maksimal 30 karakter.'],
        ];
    }
}
