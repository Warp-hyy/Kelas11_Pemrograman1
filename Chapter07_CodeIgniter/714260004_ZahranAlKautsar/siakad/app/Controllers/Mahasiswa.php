<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;
use CodeIgniter\Database\RawSql;
use CodeIgniter\Exceptions\PageNotFoundException;

class Mahasiswa extends BaseController
{
    protected $helpers = ['form', 'url'];

    public function index(): string
    {
        $model  = new MahasiswaModel();
        $search = trim((string) $this->request->getGet('q'));
        $query  = $model;

        if ($search !== '') {
            $query->groupStart()
                ->like('nim', $search)
                ->orLike(new RawSql('`nama mahasiswa`'), $search)
                ->orLike(new RawSql('`id matkul`'), $search)
                ->orLike('kelas', $search)
                ->groupEnd();
        }

        return view('mahasiswa/layout', [
            'title'   => 'Data Mahasiswa',
            'content' => view('mahasiswa/index', [
                'students' => $query->orderBy('nim', 'DESC')->findAll(),
                'search'   => $search,
                'total'    => $model->countAll(),
            ]),
        ]);
    }

    public function create(): string
    {
        return $this->formPage('Tambah Mahasiswa');
    }

    public function store()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->formData();
        $model = new MahasiswaModel();

        if ($model->find($data['nim']) !== null) {
            return redirect()->back()->withInput()->with('errors', [
                'nim' => 'NIM tersebut sudah terdaftar.',
            ]);
        }

        db_connect()->query(
            'INSERT INTO `mahasiswa` (`nim`, `nama mahasiswa`, `pwd`, `id matkul`, `kelas`, `keterangan`) VALUES (?, ?, ?, ?, ?, ?)',
            array_values($data),
        );

        return redirect()->to(site_url('mahasiswa'))->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit(int $nim): string
    {
        $student = (new MahasiswaModel())->find($nim);

        if ($student === null) {
            throw PageNotFoundException::forPageNotFound('Data mahasiswa tidak ditemukan.');
        }

        return $this->formPage('Edit Mahasiswa', $student);
    }

    public function update(int $nim)
    {
        $model   = new MahasiswaModel();
        $student = $model->find($nim);

        if ($student === null) {
            throw PageNotFoundException::forPageNotFound('Data mahasiswa tidak ditemukan.');
        }

        if (! $this->validate($this->rules(true))) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->formData();
        unset($data['nim']);

        if ($data['pwd'] === '') {
            unset($data['pwd']);
        }

        $columns = ['nama mahasiswa', 'pwd', 'id matkul', 'kelas', 'keterangan'];
        $assignments = [];
        $bindings = [];

        foreach ($columns as $column) {
            if ($column === 'pwd' && ! isset($data['pwd'])) {
                continue;
            }

            $assignments[] = '`' . $column . '` = ?';
            $bindings[] = $data[$column];
        }

        $bindings[] = $nim;
        db_connect()->query(
            'UPDATE `mahasiswa` SET ' . implode(', ', $assignments) . ' WHERE `nim` = ?',
            $bindings,
        );

        return redirect()->to(site_url('mahasiswa'))->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function delete(int $nim)
    {
        $model = new MahasiswaModel();

        if ($model->find($nim) === null) {
            throw PageNotFoundException::forPageNotFound('Data mahasiswa tidak ditemukan.');
        }

        $model->delete($nim);

        return redirect()->to(site_url('mahasiswa'))->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    private function formPage(string $title, ?array $student = null): string
    {
        return view('mahasiswa/layout', [
            'title'   => $title,
            'content' => view('mahasiswa/form', [
                'student' => $student,
                'errors'  => session()->getFlashdata('errors') ?? [],
            ]),
        ]);
    }

    private function rules(bool $editing = false): array
    {
        return [
            'nim'             => $editing ? 'permit_empty' : 'required|integer|greater_than[0]|less_than_equal_to[2147483647]',
            'nama_mahasiswa'  => 'required|max_length[200]',
            'pwd'             => $editing ? 'permit_empty|max_length[30]' : 'required|max_length[30]',
            'id_matkul'       => 'required|max_length[30]',
            'kelas'           => 'required|integer|greater_than[0]|less_than_equal_to[2147483647]',
            'keterangan'      => 'permit_empty|max_length[200]',
        ];
    }

    private function formData(): array
    {
        return [
            'nim'             => (int) $this->request->getPost('nim'),
            'nama mahasiswa'  => trim((string) $this->request->getPost('nama_mahasiswa')),
            'pwd'             => (string) $this->request->getPost('pwd'),
            'id matkul'       => trim((string) $this->request->getPost('id_matkul')),
            'kelas'           => (int) $this->request->getPost('kelas'),
            'keterangan'      => trim((string) $this->request->getPost('keterangan')),
        ];
    }
}
