<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Dashboard extends BaseController
{
    public function index(): string|RedirectResponse
    {
        helper('url');
        helper('form');

        $userId = session()->get('user_id');

        if (! $userId) {
            return redirect()->to(site_url('login'));
        }

        $user = (new UserModel())->find($userId);

        if (! is_array($user) || (int) $user['is_active'] !== 1) {
            session()->destroy();

            return redirect()->to(site_url('login'));
        }

        return view('auth/dashboard', [
            'user' => $user,
        ]);
    }
}
