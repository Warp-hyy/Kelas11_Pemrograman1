<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Landing extends BaseController
{
    public function index()
    {
        return view('landing', [
            'totalMahasiswa' => (new MahasiswaModel())->countAll(),
            'loggedIn' => (bool) session()->get('logged_in'),
        ]);
    }
}
