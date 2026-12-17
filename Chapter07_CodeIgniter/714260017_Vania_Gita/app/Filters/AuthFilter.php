<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('url');

        $userId = session()->get('user_id');

        if (! $userId) {
            $intendedPath = trim($request->getUri()->getPath(), '/');
            $indexPage = trim(config('App')->indexPage, '/');

            if ($indexPage !== '' && str_starts_with($intendedPath, $indexPage . '/')) {
                $intendedPath = substr($intendedPath, strlen($indexPage) + 1);
            }

            session()->set('intended_path', $intendedPath);

            return redirect()->to(site_url('login'));
        }

        $user = (new UserModel())->find($userId);

        if (! is_array($user) || (int) $user['is_active'] !== 1) {
            session()->destroy();

            return redirect()->to(site_url('login'));
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null): void
    {
    }
}
