<?php

namespace App\Controllers;

use App\Libraries\Auth as AuthLib;

class Auth extends BaseController
{
    protected AuthLib $auth;

    public function __construct()
    {
        $this->auth = new AuthLib();
    }

    public function login()
    {
        if ($this->auth->isLoggedIn()) {
            return redirect()->to('/dashboard');
        }

        $data = [
            'pageTitle' => 'Login | ModernHub',
        ];

        return view('auth/login', $data);
    }

    public function attemptLogin()
    {
        $rules = [
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        if ($this->auth->attempt($email, $password)) {
            $this->logActivity('login', 'User logged in successfully');

            return redirect()->to('/dashboard')->with('success', 'Welcome back, ' . session()->get('full_name') . '!');
        }

        return redirect()->back()->withInput()->with('error', 'Invalid email or password.');
    }

    public function register()
    {
        if ($this->auth->isLoggedIn()) {
            return redirect()->to('/dashboard');
        }

        $data = [
            'pageTitle' => 'Register | ModernHub',
        ];

        return view('auth/register', $data);
    }

    public function attemptRegister()
    {
        $rules = [
            'username'         => 'required|alpha_numeric|min_length[3]|max_length[100]|is_unique[users.username]',
            'email'            => 'required|valid_email|is_unique[users.email]',
            'full_name'        => 'required|max_length[255]',
            'password'         => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = model('App\Models\UserModel');

        $userModel->insert([
            'username'  => $this->request->getPost('username'),
            'email'     => $this->request->getPost('email'),
            'password'  => $this->request->getPost('password'),
            'full_name' => $this->request->getPost('full_name'),
            'role'      => 'member',
        ]);

        return redirect()->to('/login')->with('success', 'Registration successful! Please login.');
    }

    public function logout()
    {
        $this->logActivity('logout', 'User logged out');
        $this->auth->logout();

        return redirect()->to('/login')->with('success', 'You have been logged out.');
    }
}
