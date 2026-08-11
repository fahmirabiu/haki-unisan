<?= $this->extend('layouts/admin_dashboard') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/admin-submissions-compat.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/submissions.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-header">
    <div>
        <h3>Semua Pengajuan HAKI</h3>
        <p>Kelola dan pantau pengajuan Hak Kekayaan Intelektual</p>
    </div>
</div>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body table-responsive">
        <?php if (empty($submissions)): ?>
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" width="48" height="48"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                <p>Belum ada pengajuan HAKI.</p>
            </div>
        <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>No. Pengajuan</th>
                    <th>Judul</th>
                    <th>Jenis HAKI</th>
                    <th>Pemohon</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($submissions as $item): ?>
                <tr>
                    <td><code><?= esc($item['nomor_pengajuan']) ?></code></td>
                    <td><?= esc($item['judul']) ?></td>
                    <td><?= esc(jenis_haki_label($item['jenis_haki'])) ?></td>
                    <td><?= esc($item['pemohon_nama'] ?? '-') ?></td>
                    <td><span class="badge <?= status_badge_class($item['status']) ?>"><?= esc(status_label($item['status'])) ?></span></td>
                    <td><?= esc(date('d M Y', strtotime($item['created_at']))) ?></td>
                    <td class="actions">
                        <a href="<?= pengajuan_url('admin', (string) $item['id']) ?>" class="btn btn-sm btn-outline">Detail</a>
                        <form action="<?= pengajuan_url('admin', $item['id'] . '/delete') ?>" method="post" class="inline-form" onsubmit="return confirm('Yakin hapus pengajuan ini?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
