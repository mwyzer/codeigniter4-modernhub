<?php

namespace App\Controllers;

class Users extends BaseController
{
    public function index()
    {
        if ($this->isMember()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $data = $this->getPageData('Users', 'users');
        $data['users'] = model('App\Models\UserModel')->findAll();

        return view('users/index', $data);
    }

    public function create()
    {
        if ($this->isMember()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $data = $this->getPageData('Create User', 'users');
        return view('users/create', $data);
    }

    public function store()
    {
        if ($this->isMember()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $rules = [
            'username'  => 'required|alpha_numeric|min_length[3]|max_length[100]|is_unique[users.username]',
            'email'     => 'required|valid_email|is_unique[users.email]',
            'password'  => 'required|min_length[6]',
            'full_name' => 'required|max_length[255]',
            'role'      => 'required|in_list[admin,manager,member]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        model('App\Models\UserModel')->insert([
            'username'  => $this->request->getPost('username'),
            'email'     => $this->request->getPost('email'),
            'password'  => $this->request->getPost('password'),
            'full_name' => $this->request->getPost('full_name'),
            'role'      => $this->request->getPost('role'),
        ]);

        $this->logActivity('user_created', "Created user: {$this->request->getPost('username')}");

        return redirect()->to('/users')->with('success', 'User created successfully.');
    }

    public function edit(int $id)
    {
        if ($this->isMember()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $user = model('App\Models\UserModel')->find($id);
        if (!$user) {
            return redirect()->to('/users')->with('error', 'User not found.');
        }

        $data = $this->getPageData('Edit User', 'users');
        $data['user'] = $user;

        return view('users/edit', $data);
    }

    public function update(int $id)
    {
        if ($this->isMember()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $rules = [
            'username'  => "required|alpha_numeric|min_length[3]|max_length[100]|is_unique[users.username,id,{$id}]",
            'email'     => "required|valid_email|is_unique[users.email,id,{$id}]",
            'full_name' => 'required|max_length[255]',
            'role'      => 'required|in_list[admin,manager,member]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'username'  => $this->request->getPost('username'),
            'email'     => $this->request->getPost('email'),
            'full_name' => $this->request->getPost('full_name'),
            'role'      => $this->request->getPost('role'),
        ];

        $password = $this->request->getPost('password');
        if (!empty($password)) {
            $updateData['password'] = $password;
        }

        model('App\Models\UserModel')->update($id, $updateData);
        $this->logActivity('user_updated', "Updated user: {$this->request->getPost('username')}");

        return redirect()->to('/users')->with('success', 'User updated successfully.');
    }

    public function delete(int $id)
    {
        if ($this->isMember()) {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $userModel = model('App\Models\UserModel');
        $user = $userModel->find($id);

        if (!$user) {
            return redirect()->to('/users')->with('error', 'User not found.');
        }

        $userModel->delete($id);
        $this->logActivity('user_deleted', "Deleted user: {$user->username}");

        return redirect()->to('/users')->with('success', 'User deleted successfully.');
    }
}
