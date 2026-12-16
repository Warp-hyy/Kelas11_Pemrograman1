<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $users = new \App\Models\UserModel();

        return view('home', [
            'recordCount'   => db_connect()->table('kapal')->countAllResults(),
            'setupAvailable' => $users->countAllResults() === 0,
            'title'         => 'TAMIH | Monitoring Operasional Kapal',
        ]);
    }
}
