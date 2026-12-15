<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session()->get('auth_user');

        if ($user === null) {
            return redirect()->to(site_url('login'));
        }

        if (($user['role'] ?? '') !== 'admin') {
            return redirect()->to(site_url('dashboard'))->with('error', 'Halaman ini hanya dapat diakses admin.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}