<?php

namespace App\Libraries;

use App\Models\UserModel;

class Auth
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = model('App\Models\UserModel');
    }

    public function attempt(string $email, string $password): bool
    {
        $user = $this->userModel->findByEmail($email);

        if (!$user) {
            return false;
        }

        if (!$user->is_active) {
            return false;
        }

        if (!$user->verifyPassword($password)) {
            return false;
        }

        $this->setUserSession($user);

        // Update last login
        $this->userModel->update($user->id, [
            'last_login' => date('Y-m-d H:i:s')
        ]);

        return true;
    }

    public function loginById(int $userId): bool
    {
        $user = $this->userModel->find($userId);

        if (!$user || !$user->is_active) {
            return false;
        }

        $this->setUserSession($user);
        return true;
    }

    public function logout(): void
    {
        session()->remove(['user_id', 'username', 'full_name', 'email', 'role']);
        session()->destroy();
    }

    public function isLoggedIn(): bool
    {
        return session()->has('user_id');
    }

    public function getCurrentUser()
    {
        if (!$this->isLoggedIn()) {
            return null;
        }

        return $this->userModel->find(session()->get('user_id'));
    }

    public function hasRole(string $role): bool
    {
        return session()->get('role') === $role;
    }

    public function hasAnyRole(array $roles): bool
    {
        return in_array(session()->get('role'), $roles);
    }

    protected function setUserSession($user): void
    {
        session()->set([
            'user_id'    => $user->id,
            'username'   => $user->username,
            'full_name'  => $user->full_name,
            'email'      => $user->email,
            'role'       => $user->role,
            'isLoggedIn' => true,
        ]);
    }
}
