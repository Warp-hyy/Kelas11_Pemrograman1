<?php

namespace App\Controllers;

use App\Models\KapalModel;

class Kapal extends BaseController
{
    protected KapalModel $kapal;

    public function __construct()
    {
        $this->kapal = new KapalModel();
    }

    public function index()
    {
        return view('kapal/index', [
            'kapal' => $this->kapal->orderBy('nomor_kip', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('kapal/form', [
            'mode' => 'create',
            'kapal' => null,
        ]);
    }

    public function store()
    {
        $data = $this->request->getPost(['nomor_kip', 'equipment', 'keterangan', 'jam_stop']);

        if (! $this->kapal->insert($data)) {
            return redirect()->back()->withInput()->with('errors', $this->kapal->errors());
        }

        return redirect()->to('/kapal')->with('success', 'Data kapal berhasil ditambahkan.');
    }

    public function edit(int $nomorKip)
    {
        $row = $this->kapal->find($nomorKip);

        if (! $row) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('kapal/form', [
            'mode' => 'edit',
            'kapal' => $row,
        ]);
    }

    public function update(int $nomorKip)
    {
        $data = $this->request->getPost(['equipment', 'keterangan', 'jam_stop']);

        $rules = [
            'equipment' => 'required|max_length[255]',
            'keterangan' => 'required|max_length[255]',
            'jam_stop' => 'required|integer',
        ];

        if (! $this->validateData($data, $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->kapal->update($nomorKip, $this->validator->getValidated());

        return redirect()->to('/kapal')->with('success', 'Data kapal berhasil diperbarui.');
    }

    public function delete(int $nomorKip)
    {
        $this->kapal->delete($nomorKip);

        return redirect()->to('/kapal')->with('success', 'Data kapal berhasil dihapus.');
    }
}
