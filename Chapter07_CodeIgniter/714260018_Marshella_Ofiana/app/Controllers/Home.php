<?php

namespace App\Controllers;

use App\Models\MahasiswaRepository;

class Home extends BaseController
{
    public function index(): string
    {
        return view('landing');
    }

    public function dashboard(): string
    {
        $repository = new MahasiswaRepository();
        $rows       = $repository->findAll();

        return view('dashboard', [
            'total'      => $repository->countAll(),
            'recentRows' => array_slice($rows, 0, 5),
            'error'      => session()->getFlashdata('error'),
        ]);
    }
}
