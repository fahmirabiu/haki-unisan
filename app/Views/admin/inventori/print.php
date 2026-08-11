<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak — <?= esc($item['certificate_number']) ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; color: #111; }
        h1 { font-size: 1.25rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f5f5f5; width: 32%; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <button class="no-print" onclick="window.print()">Cetak</button>
    <h1>Detail Inventori HAKI — UIG</h1>
    <table>
        <tr><th>No. Sertifikat</th><td><?= esc($item['certificate_number']) ?></td></tr>
        <tr><th>Judul</th><td><?= esc($item['title']) ?></td></tr>
        <tr><th>Jenis</th><td><?= esc(inventori_type_label($item['type'])) ?></td></tr>
        <tr><th>Pemilik</th><td><?= esc($item['owner_name']) ?></td></tr>
        <tr><th>Fakultas</th><td><?= esc($item['faculty_nama'] ?? '-') ?></td></tr>
        <tr><th>Prodi</th><td><?= esc($item['prodi_nama'] ?? '-') ?></td></tr>
        <tr><th>Tgl Terbit</th><td><?= esc($item['issue_date']) ?></td></tr>
        <tr><th>Masa Berlaku</th><td><?= esc($item['expired_date'] ?? '-') ?></td></tr>
        <tr><th>Status</th><td><?= esc(inventori_status_label($item['status'])) ?></td></tr>
    </table>
    <script>window.onload = () => window.print();</script>
</body>
</html>
