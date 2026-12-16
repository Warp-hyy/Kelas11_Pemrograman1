<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return view('landing', [
            'isLoggedIn' => session()->get('user_id') !== null,
            'userName'   => session()->get('user_name'),
        ]);
    }
}
