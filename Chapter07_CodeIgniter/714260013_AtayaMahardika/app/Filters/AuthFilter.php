<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $email = strtolower((string) session()->get('auth_email'));
        $role = session()->get('auth_role');
        $adminEmail = 'ataya.mahardikamulyadi@gmail.com';
        $isAdmin = $role === 'admin' && $email === $adminEmail;
        $isRegisteredUser = false;

        foreach (session()->get('auth_accounts') ?? [] as $account) {
            if ($account['email'] === $email && $role === 'user') {
                $isRegisteredUser = true;
                break;
            }
        }

        if (! session()->get('auth_logged_in') || (! $isAdmin && ! $isRegisteredUser)) {
            session()->remove(['auth_logged_in', 'auth_email', 'auth_name', 'auth_role']);
            return redirect()->to('/login')->with('error', 'Silakan masuk untuk membuka dashboard.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
