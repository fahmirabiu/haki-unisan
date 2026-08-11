<?php

if (! function_exists('jenis_haki_options')) {
    function jenis_haki_options(): array
    {
        return [
            'hak_cipta'       => 'Hak Cipta',
            'paten'           => 'Paten',
            'merek_dagang'    => 'Merek Dagang',
            'desain_industri' => 'Desain Industri',
            'rahasia_dagang'  => 'Rahasia Dagang',
        ];
    }
}

if (! function_exists('jenis_haki_label')) {
    function jenis_haki_label(?string $jenis): string
    {
        return jenis_haki_options()[$jenis] ?? '-';
    }
}

if (! function_exists('status_options')) {
    function status_options(): array
    {
        return [
            'draft'             => 'Draft',
            'diajukan'          => 'Diajukan',
            'review_dosen'      => 'Review Dosen',
            'review_admin'      => 'Review Admin',
            'revisi'            => 'Revisi',
            'disetujui'         => 'Disetujui',
            'terdaftar_djki'    => 'Terdaftar DJKI',
            'sertifikat_terbit' => 'Sertifikat Terbit',
            'ditolak'           => 'Ditolak',
        ];
    }
}

if (! function_exists('status_label')) {
    function status_label(?string $status): string
    {
        return status_options()[$status] ?? '-';
    }
}

if (! function_exists('status_badge_class')) {
    function status_badge_class(?string $status): string
    {
        return match ($status) {
            'draft'        => 'badge-gray',
            'diajukan'     => 'badge-blue',
            'review_dosen' => 'badge-orange',
            'review_admin' => 'badge-purple',
            'revisi'       => 'badge-yellow',
            'disetujui'         => 'badge-green',
            'terdaftar_djki'    => 'badge-green',
            'sertifikat_terbit' => 'badge-green',
            'ditolak'           => 'badge-red',
            default             => 'badge-gray',
        };
    }
}

if (! function_exists('submission_editable')) {
    function submission_editable(?string $status): bool
    {
        return in_array($status, ['draft', 'revisi'], true);
    }
}

if (! function_exists('submission_deletable')) {
    function submission_deletable(?string $status): bool
    {
        return $status === 'draft';
    }
}

if (! function_exists('pengajuan_url')) {
    function pengajuan_url(?string $role, string $path = ''): string
    {
        $base = match ($role) {
            'admin'     => 'admin/pengajuan',
            'dosen'     => 'dosen/pengajuan',
            'mahasiswa' => 'mahasiswa/pengajuan',
            default     => 'mahasiswa/pengajuan',
        };

        return base_url(trim($base . '/' . ltrim($path, '/'), '/'));
    }
}
