<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Home extends BaseController
{
    public function index(): string
    {
        return view('landing', [
            'totalMahasiswa' => (new MahasiswaModel())->countAll(),
        ]);
    }
}
