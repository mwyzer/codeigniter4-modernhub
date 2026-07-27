<?php

if (!function_exists('is_logged_in')) {
    function is_logged_in(): bool
    {
        return session()->has('user_id');
    }
}

if (!function_exists('current_user_id')) {
    function current_user_id(): ?int
    {
        return session()->get('user_id') ? (int) session()->get('user_id') : null;
    }
}

if (!function_exists('current_user_role')) {
    function current_user_role(): ?string
    {
        return session()->get('role');
    }
}

if (!function_exists('has_role')) {
    function has_role(string $role): bool
    {
        return session()->get('role') === $role;
    }
}

if (!function_exists('is_admin')) {
    function is_admin(): bool
    {
        return session()->get('role') === 'admin';
    }
}

if (!function_exists('is_manager')) {
    function is_manager(): bool
    {
        return session()->get('role') === 'manager';
    }
}
