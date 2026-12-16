<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Home extends BaseController
{
    public function index()
    {
        if (! session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $mahasiswa = new MahasiswaModel();

        return view('dashboard', [
            'totalMahasiswa' => $mahasiswa->countAll(),
            'mahasiswaTerbaru' => $mahasiswa
                ->select('nim, nama_mahasiswa, kelas, prodi, `id matkul` AS id_matkul')
                ->orderBy('nim', 'DESC')
                ->findAll(5),
        ]);
    }
}
