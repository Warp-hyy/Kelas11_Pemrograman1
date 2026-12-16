<?php

namespace App\Controllers;

class Home extends BaseController
{
    protected $helpers = ['form', 'url'];

    public function index(): string
    {
        return view('home');
    }
}
