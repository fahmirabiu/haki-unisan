<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 1.5rem; font-size: 12px; }
        h1 { font-size: 16px; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border: 1px solid #333; padding: 6px; }
        th { background: #eee; }
        .meta { color: #555; margin-bottom: 1rem; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <button class="no-print" onclick="window.print()">Cetak / Simpan PDF</button>
    <h1>Laporan Inventori HAKI — Universitas Ichsan Gorontalo</h1>
    <p class="meta">Dicetak: <?= date('d/m/Y H:i') ?> · Total: <?= count($items) ?> data</p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. Sertifikat</th>
                <th>Judul</th>
                <th>Jenis</th>
                <th>Pemilik</th>
                <th>Fakultas</th>
                <th>Tgl Terbit</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $n = 1; foreach ($items as $row): ?>
            <tr>
                <td><?= $n++ ?></td>
                <td><?= esc($row['certificate_number']) ?></td>
                <td><?= esc($row['title']) ?></td>
                <td><?= esc(inventori_type_label($row['type'])) ?></td>
                <td><?= esc($row['owner_name']) ?></td>
                <td><?= esc($row['faculty_nama'] ?? '-') ?></td>
                <td><?= esc($row['issue_date'] ?? '') ?></td>
                <td><?= esc(inventori_status_label($row['status'])) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php if ($autoPrint): ?><script>window.onload = () => window.print();</script><?php endif; ?>
</body>
</html>
