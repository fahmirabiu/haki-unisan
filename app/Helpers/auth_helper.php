<?php

if (! function_exists('dashboard_url')) {
    /**
     * Return dashboard URL based on user role.
     */
    function dashboard_url(?string $role): string
    {
        return match ($role) {
            'admin'     => '/admin/dashboard',
            'dosen'     => '/dosen/dashboard',
            'mahasiswa' => '/mahasiswa/dashboard',
            default     => '/login',
        };
    }
}

if (! function_exists('role_label')) {
    /**
     * Return human-readable role label.
     */
    function role_label(?string $role): string
    {
        return match ($role) {
            'admin'     => 'Administrator',
            'dosen'     => 'Dosen',
            'mahasiswa' => 'Mahasiswa',
            default     => 'Pengguna',
        };
    }
}
