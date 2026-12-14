<?php

namespace App\Controllers;

use App\Models\BahasaModel;

class Bahasa extends BaseController
{
    public function index()
    {
        $model = new BahasaModel();
        $data['bahasa'] = $model->findAll();

        return view('bahasa_view', $data);
    }
}