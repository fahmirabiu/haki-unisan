<?php

if (! function_exists('inventori_type_options')) {
    function inventori_type_options(): array
    {
        return [
            'hak_cipta'       => 'Hak Cipta',
            'paten'           => 'Paten',
            'merek'           => 'Merek',
            'desain_industri' => 'Desain Industri',
            'rahasia_dagang'  => 'Rahasia Dagang',
        ];
    }
}

if (! function_exists('inventori_type_label')) {
    function inventori_type_label(?string $type): string
    {
        return inventori_type_options()[$type] ?? '-';
    }
}

if (! function_exists('submission_to_inventori_type')) {
    function submission_to_inventori_type(?string $jenis): string
    {
        return match ($jenis) {
            'merek_dagang' => 'merek',
            default        => $jenis ?? 'hak_cipta',
        };
    }
}

if (! function_exists('inventori_status_options')) {
    function inventori_status_options(): array
    {
        return [
            'aktif'            => 'Aktif',
            'akan_kadaluarsa'  => 'Akan Kadaluarsa',
            'kadaluarsa'       => 'Kadaluarsa',
            'arsip'            => 'Arsip',
        ];
    }
}

if (! function_exists('inventori_status_label')) {
    function inventori_status_label(?string $status): string
    {
        return inventori_status_options()[$status] ?? '-';
    }
}

if (! function_exists('inventori_status_badge')) {
    function inventori_status_badge(?string $status): string
    {
        return match ($status) {
            'aktif'           => 'badge-green',
            'akan_kadaluarsa' => 'badge-yellow',
            'kadaluarsa'      => 'badge-red',
            'arsip'           => 'badge-gray',
            default           => 'badge-gray',
        };
    }
}

if (! function_exists('inventori_url')) {
    function inventori_url(string $path = ''): string
    {
        $map = [
            ''        => 'admin/inventori',
            'data'    => 'admin/inventori/data',
            'laporan' => 'admin/inventori/laporan',
        ];
        if (isset($map[$path])) {
            return base_url($map[$path]);
        }

        return base_url('admin/inventori/' . ltrim($path, '/'));
    }
}

if (! function_exists('submission_inventory_eligible')) {
    function submission_inventory_eligible(?string $status): bool
    {
        return in_array($status, ['terdaftar_djki', 'sertifikat_terbit', 'disetujui'], true);
    }
}

if (! function_exists('inventori_file_url')) {
    function inventori_file_url(?string $relativePath): ?string
    {
        if ($relativePath === null || $relativePath === '') {
            return null;
        }

        return base_url('admin/inventori/file/' . str_replace(['\\', '/'], '|', $relativePath));
    }
}
