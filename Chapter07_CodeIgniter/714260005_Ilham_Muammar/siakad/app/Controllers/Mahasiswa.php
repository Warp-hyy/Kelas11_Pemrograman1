<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Mahasiswa extends BaseController
{
    private MahasiswaModel $mahasiswa;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->mahasiswa = new MahasiswaModel();
    }

    public function index()
    {
        if (! session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $keyword = trim((string) $this->request->getGet('q'));
        $builder = $this->mahasiswa->select(
            'nim, nama_mahasiswa, kelas, prodi, keterangan, `id matkul` AS id_matkul'
        );

        if ($keyword !== '') {
            $builder = $builder->groupStart()
                ->like('nim', $keyword)
                ->orLike('nama_mahasiswa', $keyword)
                ->orLike('kelas', $keyword)
                ->orLike('prodi', $keyword)
                ->groupEnd();
        }

        return view('mahasiswa/index', [
            'mahasiswa' => $builder->orderBy('nim', 'ASC')->paginate(10),
            'pager' => $this->mahasiswa->pager,
            'keyword' => $keyword,
        ]);
    }

    public function create()
    {
        if (! session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        return view('mahasiswa/form', ['mahasiswa' => null]);
    }

    public function store()
    {
        if (! session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $data = $this->request->getPost([
            'nim',
            'nama_mahasiswa',
            'kelas',
            'prodi',
            'keterangan',
            'id_matkul',
        ]);

        $rules = [
            'nim' => 'required|numeric|max_length[20]|is_unique[tb_mahasiswa.nim]',
            'nama_mahasiswa' => 'required|max_length[60]',
            'kelas' => 'required|max_length[60]',
            'prodi' => 'required|max_length[60]',
            'keterangan' => 'required|max_length[60]',
            'id_matkul' => 'required|max_length[10]',
        ];

        if (! $this->validateData($data, $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $result = $this->mahasiswa->db->query(
            'INSERT INTO `tb_mahasiswa` (`nim`, `nama_mahasiswa`, `kelas`, `prodi`, `keterangan`, `id matkul`) VALUES (?, ?, ?, ?, ?, ?)',
            [
                $data['nim'],
                $data['nama_mahasiswa'],
                $data['kelas'],
                $data['prodi'],
                $data['keterangan'],
                $data['id_matkul'],
            ]
        );

        if ($result === false) {
            $this->logger->error('Failed to insert student record.', [
                'nim' => $data['nim'],
                'database_error' => $this->mahasiswa->db->error(),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('errors', ['Data mahasiswa gagal disimpan. Silakan coba kembali.']);
        }

        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit(int $nim)
    {
        if (! session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $mahasiswa = $this->mahasiswa
            ->select('nim, nama_mahasiswa, kelas, prodi, keterangan, `id matkul` AS id_matkul')
            ->find($nim);
        if (! $mahasiswa) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('mahasiswa/form', ['mahasiswa' => $mahasiswa]);
    }

    public function update(int $nim)
    {
        if (! session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $data = $this->request->getPost([
            'nim',
            'nama_mahasiswa',
            'kelas',
            'prodi',
            'keterangan',
            'id_matkul',
        ]);
        $rules = [
            'nim' => "required|numeric|max_length[20]|is_unique[tb_mahasiswa.nim,nim,$nim]",
            'nama_mahasiswa' => 'required|max_length[60]',
            'kelas' => 'required|max_length[60]',
            'prodi' => 'required|max_length[60]',
            'keterangan' => 'required|max_length[60]',
            'id_matkul' => 'required|max_length[10]',
        ];

        if (! $this->validateData($data, $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if (! $this->mahasiswa->find($nim)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $result = $this->mahasiswa->db->query(
            'UPDATE `tb_mahasiswa` SET `nim` = ?, `nama_mahasiswa` = ?, `kelas` = ?, `prodi` = ?, `keterangan` = ?, `id matkul` = ? WHERE `nim` = ?',
            [
                $data['nim'],
                $data['nama_mahasiswa'],
                $data['kelas'],
                $data['prodi'],
                $data['keterangan'],
                $data['id_matkul'],
                $nim,
            ]
        );

        if ($result === false) {
            $this->logger->error('Failed to update student record.', [
                'nim' => $nim,
                'database_error' => $this->mahasiswa->db->error(),
            ]);

            return redirect()->back()
                ->withInput()
                ->with('errors', ['Perubahan data mahasiswa gagal disimpan. Silakan coba kembali.']);
        }
        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function delete(int $nim)
    {
        if (! session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $this->mahasiswa->delete($nim);
        return redirect()->to('/mahasiswa')->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
