<?php

namespace App\Entities;

use CodeIgniter\Entity\Entity;

class User extends Entity
{
    protected $dates = ['created_at', 'updated_at', 'deleted_at', 'last_login'];
    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected $hidden = ['password'];

    public function setPassword(string $password): self
    {
        $this->attributes['password'] = password_hash($password, PASSWORD_BCRYPT);
        return $this;
    }

    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->attributes['password']);
    }

    public function isAdmin(): bool
    {
        return $this->attributes['role'] === 'admin';
    }

    public function isManager(): bool
    {
        return $this->attributes['role'] === 'manager';
    }

    public function isMember(): bool
    {
        return $this->attributes['role'] === 'member';
    }

    public function hasRole(string $role): bool
    {
        return $this->attributes['role'] === $role;
    }

    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->attributes['role'], $roles);
    }

    public function getAvatarUrl(): string
    {
        if ($this->attributes['avatar']) {
            return base_url('assets/avatars/' . $this->attributes['avatar']);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->attributes['full_name']) . '&background=6366f1&color=fff';
    }

    public function getRoleBadge(): string
    {
        $badges = [
            'admin'   => 'bg-purple-100 text-purple-800',
            'manager' => 'bg-blue-100 text-blue-800',
            'member'  => 'bg-green-100 text-green-800',
        ];
        return $badges[$this->attributes['role']] ?? 'bg-gray-100 text-gray-800';
    }

    public function getRoleLabel(): string
    {
        return ucfirst($this->attributes['role']);
    }
}
