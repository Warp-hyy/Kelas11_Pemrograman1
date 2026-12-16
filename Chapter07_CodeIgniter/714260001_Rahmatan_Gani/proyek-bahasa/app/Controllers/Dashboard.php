<?php

namespace App\Controllers;

use App\Models\BahasaModel;

class Dashboard extends BaseController
{
    public function index()
    {
        // Cek login
        if (!session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu');
        }

        $model = new BahasaModel();
        $data['bahasa'] = $model->orderBy('urutan', 'ASC')->findAll();
        $data['user'] = [
            'full_name' => session()->get('full_name'),
            'username' => session()->get('username')
        ];

        return view('dashboard/index', $data);
    }
}
