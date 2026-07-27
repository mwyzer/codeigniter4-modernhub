<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (!session()->has('user_id')) {
            return redirect()->to('/login')->with('error', 'Please login to access this page.');
        }

        // Check if user is active
        $userModel = model('App\Models\UserModel');
        $user = $userModel->find(session()->get('user_id'));

        if (!$user || !$user->is_active) {
            session()->destroy();
            return redirect()->to('/login')->with('error', 'Your account has been deactivated.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No action needed after
    }
}
