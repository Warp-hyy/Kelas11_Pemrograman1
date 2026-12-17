<?php

namespace App\Controllers;

use App\Models\BahasaModel;

class Dashboard extends BaseController
{
    public function index()
    {
        // Debug session
        log_message('error', 'Session data: ' . print_r(session()->get(), true));
        log_message('error', 'Session ID: ' . session()->session_id);
        log_message('error', 'logged_in value: ' . var_export(session()->get('logged_in'), true));
        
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
