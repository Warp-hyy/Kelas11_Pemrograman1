<?php

namespace App\Controllers;

use App\Models\FalahProductionModel;

class Home extends BaseController
{
    public function index(): string
    {
        $model = new FalahProductionModel();
        $records = $model->findAll();
        $courses = array_unique(array_column($records, 'id_matkul'));

        return view('home/index', [
            'totalRecords' => count($records),
            'totalCourses' => count($courses),
        ]);
    }
}
