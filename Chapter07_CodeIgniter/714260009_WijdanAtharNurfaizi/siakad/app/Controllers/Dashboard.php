<?php

namespace App\Controllers;

use App\Models\FalahProductionModel;

class Dashboard extends BaseController
{
    private FalahProductionModel $model;

    public function initController($request, $response, $logger)
    {
        parent::initController($request, $response, $logger);
        $this->model = new FalahProductionModel();
    }

    public function index()
    {
        $search = trim((string) $this->request->getGet('q'));
        $builder = $this->model->builder();

        if ($search !== '') {
            $builder->groupStart()
                ->like('nim', $search)
                ->orLike('nama', $search)
                ->orLike('kelas', $search)
                ->orLike('prodi', $search)
                ->orLike('keterangan', $search)
                ->orLike('id_matkul', $search)
                ->groupEnd();
        }

        $records = $builder->orderBy('nim', 'ASC')->get()->getResultArray();

        return view('dashboard/index', [
            'records' => $records,
            'search'  => $search,
        ]);
    }

    public function create()
    {
        return view('dashboard/form', [
            'record' => null,
            'action' => '/dashboard/store',
        ]);
    }

    public function store()
    {
        $data = $this->getFormData();

        if (! $this->model->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/dashboard')->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit(int $nim)
    {
        $record = $this->model->find($nim);

        if ($record === null) {
            return redirect()->to('/dashboard')->with('error', 'Data tidak ditemukan.');
        }

        return view('dashboard/form', [
            'record' => $record,
            'action' => '/dashboard/update/' . $nim,
        ]);
    }

    public function update(int $nim)
    {
        $data = $this->getFormData();

        if (! $this->model->update($nim, $data)) {
            return redirect()->back()->withInput()->with('errors', $this->model->errors());
        }

        return redirect()->to('/dashboard')->with('success', 'Data berhasil diperbarui.');
    }

    public function delete(int $nim)
    {
        if (! $this->model->delete($nim)) {
            return redirect()->to('/dashboard')->with('error', 'Data gagal dihapus.');
        }

        return redirect()->to('/dashboard')->with('success', 'Data berhasil dihapus.');
    }

    private function getFormData(): array
    {
        return [
            'nim'        => (int) $this->request->getPost('nim'),
            'nama'       => trim((string) $this->request->getPost('nama')),
            'kelas'      => trim((string) $this->request->getPost('kelas')),
            'prodi'      => trim((string) $this->request->getPost('prodi')),
            'keterangan' => trim((string) $this->request->getPost('keterangan')),
            'id_matkul'  => (int) $this->request->getPost('id_matkul'),
        ];
    }
}
