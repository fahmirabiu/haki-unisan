<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/submissions.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('sidebar') ?>
<a href="<?= pengajuan_url($role) ?>" class="nav-item active">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
    <?= $role === 'mahasiswa' ? 'Pengajuan Saya' : 'Pengajuan HAKI' ?>
</a>
<?php if ($role === 'mahasiswa'): ?>
<a href="<?= pengajuan_url('mahasiswa', 'create') ?>" class="nav-item">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
    Tambah Pengajuan
</a>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-header">
    <div>
        <h3><?= $role === 'mahasiswa' ? 'Pengajuan HAKI Saya' : ($role === 'admin' ? 'Semua Pengajuan HAKI' : 'Review Pengajuan HAKI') ?></h3>
        <p>Kelola dan pantau pengajuan Hak Kekayaan Intelektual</p>
    </div>
    <?php if ($role === 'mahasiswa'): ?>
    <a href="<?= pengajuan_url('mahasiswa', 'create') ?>" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M12 5v14M5 12h14"/></svg>
        Tambah Pengajuan
    </a>
    <?php endif; ?>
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
                <?php if ($role === 'mahasiswa'): ?>
                <a href="<?= pengajuan_url('mahasiswa', 'create') ?>" class="btn btn-primary">Buat Pengajuan Pertama</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>No. Pengajuan</th>
                    <th>Judul</th>
                    <th>Jenis HAKI</th>
                    <?php if ($role !== 'mahasiswa'): ?>
                    <th>Pemohon</th>
                    <?php endif; ?>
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
                    <?php if ($role !== 'mahasiswa'): ?>
                    <td><?= esc($item['pemohon_nama'] ?? '-') ?></td>
                    <?php endif; ?>
                    <td><span class="badge <?= status_badge_class($item['status']) ?>"><?= esc(status_label($item['status'])) ?></span></td>
                    <td><?= esc(date('d M Y', strtotime($item['created_at']))) ?></td>
                    <td class="actions">
                        <a href="<?= pengajuan_url($role, (string) $item['id']) ?>" class="btn btn-sm btn-outline">Detail</a>
                        <?php if ($role === 'mahasiswa' && submission_editable($item['status'])): ?>
                        <a href="<?= pengajuan_url('mahasiswa', $item['id'] . '/edit') ?>" class="btn btn-sm btn-outline">Edit</a>
                        <?php endif; ?>
                        <?php if ($role === 'mahasiswa' && submission_deletable($item['status'])): ?>
                        <form action="<?= pengajuan_url('mahasiswa', $item['id'] . '/delete') ?>" method="post" class="inline-form" onsubmit="return confirm('Yakin hapus pengajuan ini?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                        <?php endif; ?>
                        <?php if ($role === 'admin'): ?>
                        <form action="<?= pengajuan_url('admin', $item['id'] . '/delete') ?>" method="post" class="inline-form" onsubmit="return confirm('Yakin hapus pengajuan ini?')">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
