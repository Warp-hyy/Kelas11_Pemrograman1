<?php

namespace App\Controllers;

use App\Models\MahasiswaRepository;

class Mahasiswa extends BaseController
{
    public function index(): string
    {
        helper(['form', 'url']);

        $repository = new MahasiswaRepository();
        $search     = trim((string) $this->request->getGet('q'));
        $rows       = $repository->findAll($search);
        $tokens     = [];

        foreach ($rows as $row) {
            $tokens[] = $this->encodeRow($row);
        }

        return view('mahasiswa/index', [
            'rows'      => $rows,
            'rowTokens' => $tokens,
            'search'    => $search,
            'total'     => $repository->countAll(),
            'errors'    => session()->getFlashdata('errors') ?? [],
            'message'   => session()->getFlashdata('message'),
            'error'     => session()->getFlashdata('error'),
            'formMode'  => old('mode') ?? session()->getFlashdata('formMode') ?? 'create',
            'formRow'   => old('original_row') ?? session()->getFlashdata('formRow') ?? '',
        ]);
    }

    public function save()
    {
        helper('url');

        $mode      = $this->request->getPost('mode') === 'edit' ? 'edit' : 'create';
        $rowToken  = (string) $this->request->getPost('original_row');
        $original  = $mode === 'edit' ? $this->decodeRow($rowToken) : null;

        if ($mode === 'edit' && $original === null) {
            return redirect()->to(site_url('mahasiswa'))->with('error', 'Data yang akan diedit tidak valid.');
        }

        $rules = [
            'nim'            => 'required|regex_match[/^[0-9]+$/]|max_length[10]|less_than_equal_to[2147483647]',
            'nama_mahasiswa' => 'required|max_length[50]',
            'kelas'          => 'required|max_length[50]',
            'prodi'          => 'required|max_length[50]',
            'keterangan'     => 'required|max_length[50]',
            'id_matkul'      => 'required|max_length[50]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('formMode', $mode)
                ->with('formRow', $rowToken);
        }

        $values = [];

        foreach (MahasiswaRepository::COLUMNS as $column) {
            $values[$column] = trim((string) $this->request->getPost($column));
        }

        $repository = new MahasiswaRepository();
        $saved = $mode === 'edit'
            ? $repository->updateExact($original, $values)
            : $repository->insert($values);

        if (! $saved) {
            return redirect()->to(site_url('mahasiswa'))->with('error', 'Data tidak tersimpan. Periksa koneksi database dan data yang dipilih.');
        }

        return redirect()->to(site_url('mahasiswa'))->with('message', $mode === 'edit'
            ? 'Data mahasiswa berhasil diperbarui.'
            : 'Mahasiswa berhasil ditambahkan.');
    }

    public function delete()
    {
        helper('url');

        $original = $this->decodeRow((string) $this->request->getPost('row'));

        if ($original === null) {
            return redirect()->to(site_url('mahasiswa'))->with('error', 'Data yang akan dihapus tidak valid.');
        }

        if (! (new MahasiswaRepository())->deleteExact($original)) {
            return redirect()->to(site_url('mahasiswa'))->with('error', 'Data tidak ditemukan atau sudah berubah.');
        }

        return redirect()->to(site_url('mahasiswa'))->with('message', 'Data mahasiswa berhasil dihapus.');
    }

    private function encodeRow(array $row): string
    {
        $json = json_encode($row, JSON_THROW_ON_ERROR);

        return rtrim(strtr(base64_encode($json), '+/', '-_'), '=');
    }

    private function decodeRow(string $token): ?array
    {
        $encoded = strtr($token, '-_', '+/');
        $encoded .= str_repeat('=', (4 - strlen($encoded) % 4) % 4);
        $json = base64_decode($encoded, true);

        if ($json === false) {
            return null;
        }

        $row = json_decode($json, true);

        if (! is_array($row) || array_diff(MahasiswaRepository::COLUMNS, array_keys($row)) !== []) {
            return null;
        }

        foreach (MahasiswaRepository::COLUMNS as $column) {
            if (! is_string($row[$column]) && ! is_int($row[$column])) {
                return null;
            }
        }

        return $row;
    }
}