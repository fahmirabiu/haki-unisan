<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; margin: 28px; }
        h1 { font-size: 15px; margin: 0 0 6px; }
        .sub { font-size: 10px; color: #64748b; margin-bottom: 18px; }
        table.info { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        table.info td { padding: 6px 8px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        table.info td.label { width: 32%; font-weight: bold; color: #475569; background: #f8fafc; }
        .footer { margin-top: 24px; font-size: 8px; color: #94a3b8; text-align: center; }
    </style>
</head>
<body>
    <h1><?= esc($item['title'] ?? 'Detail Inventori HAKI') ?></h1>
    <p class="sub">No. Sertifikat: <?= esc($item['certificate_number'] ?? '-') ?> · Dicetak: <?= esc($generatedAt) ?></p>
    <table class="info">
        <tr><td class="label">Jenis HAKI</td><td><?= esc(inventori_type_label($item['type'] ?? '')) ?></td></tr>
        <tr><td class="label">Pemilik</td><td><?= esc($item['owner_name'] ?? '-') ?></td></tr>
        <tr><td class="label">Fakultas</td><td><?= esc($item['faculty_nama'] ?? '-') ?></td></tr>
        <tr><td class="label">Program Studi</td><td><?= esc($item['prodi_nama'] ?? '-') ?></td></tr>
        <tr><td class="label">Tanggal Terbit</td><td><?= esc($item['issue_date'] ? date('d F Y', strtotime($item['issue_date'])) : '-') ?></td></tr>
        <tr><td class="label">Masa Berlaku</td><td><?= esc($item['expired_date'] ? date('d F Y', strtotime($item['expired_date'])) : 'Tidak terbatas / belum diisi') ?></td></tr>
        <tr><td class="label">Status</td><td><?= esc(inventori_status_label($item['status'] ?? '')) ?></td></tr>
        <?php if (! empty($item['document_link'])): ?>
        <tr><td class="label">Link Dokumen</td><td><?= esc($item['document_link']) ?></td></tr>
        <?php endif; ?>
        <?php if (! empty($item['nomor_pengajuan'])): ?>
        <tr><td class="label">No. Pengajuan</td><td><?= esc($item['nomor_pengajuan']) ?></td></tr>
        <?php endif; ?>
    </table>
    <p class="footer">Universitas Ichsan Gorontalo — Inventori HAKI Terdaftar</p>
</body>
</html>
