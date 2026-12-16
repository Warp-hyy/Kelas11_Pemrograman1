<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null): ResponseInterface|string|null
    {
        $session = service('session');
        $user    = $session->get('auth_user');
        $mode    = $arguments[0] ?? null;

        if ($mode === 'guest') {
            return $user === null ? null : redirect()->to(site_url('akun'));
        }

        if ($user === null) {
            return redirect()->to(site_url('login'))->with('error', 'Silakan masuk untuk melanjutkan.');
        }

        if ($mode === 'admin' && ($user['role'] ?? null) !== 'admin') {
            return service('response')
                ->setStatusCode(403)
                ->setBody(view('auth/forbidden'));
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null): ?ResponseInterface
    {
        return null;
    }
}
