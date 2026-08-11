<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; margin: 24px; }
        h1 { font-size: 14px; margin: 0 0 4px; color: #0f172a; }
        .meta { font-size: 9px; color: #64748b; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 5px 6px; text-align: left; vertical-align: top; }
        th { background: #f1f5f9; font-weight: bold; font-size: 9px; }
        td { font-size: 9px; }
        .footer { margin-top: 20px; font-size: 8px; color: #94a3b8; text-align: center; }
    </style>
</head>
<body>
    <h1><?= esc($title) ?></h1>
    <p class="meta">Universitas Ichsan Gorontalo · Dicetak: <?= esc($generatedAt) ?> · Total: <?= count($items) ?> data</p>
    <table>
        <thead>
            <tr>
                <th width="24">No</th>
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
                <td><?= esc($row['certificate_number'] ?? '') ?></td>
                <td><?= esc($row['title'] ?? '') ?></td>
                <td><?= esc(inventori_type_label($row['type'] ?? '')) ?></td>
                <td><?= esc($row['owner_name'] ?? '') ?></td>
                <td><?= esc($row['faculty_nama'] ?? '-') ?></td>
                <td><?= esc($row['issue_date'] ?? '') ?></td>
                <td><?= esc(inventori_status_label($row['status'] ?? '')) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p class="footer">Dokumen ini dihasilkan otomatis oleh Sistem Inventori HAKI UIG.</p>
</body>
</html>
