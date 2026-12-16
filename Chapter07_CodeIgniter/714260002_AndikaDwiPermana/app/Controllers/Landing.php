<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Landing extends BaseController
{
    public function index(): string
    {
        $mahasiswaModel = new MahasiswaModel();
        $db = db_connect();
        $isLoggedIn = session()->has('user_id');

        return view('landing/index', [
            'totalMahasiswa' => $mahasiswaModel->countAll(),
            'totalAktif'     => $db->table('tb_mahasiswa')->where('keterangan', 'Aktif')->countAllResults(),
            'totalKelas'     => count($db->table('tb_mahasiswa')->select('kelas')->distinct()->get()->getResultArray()),
            'totalProdi'     => count($db->table('tb_mahasiswa')->select('prodi')->distinct()->get()->getResultArray()),
            'mahasiswas'     => $isLoggedIn ? $mahasiswaModel->orderBy('nim', 'DESC')->findAll(3) : [],
            'isLoggedIn'     => $isLoggedIn,
        ]);
    }
}
