<?php

namespace App\Controllers;

use App\Models\BahasaModel;

class Home extends BaseController
{
    public function index()
    {
        $model = new BahasaModel();
        $data['bahasa'] = $model->orderBy('urutan', 'ASC')->findAll();

        return view('bahasa_view', $data);
    }
}