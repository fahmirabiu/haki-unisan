<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/submissions.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('sidebar') ?>
<a href="<?= pengajuan_url($role) ?>" class="nav-item active">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
    Pengajuan HAKI
</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="page-header">
    <div>
        <h3>Detail Pengajuan HAKI</h3>
        <p><code><?= esc($submission['nomor_pengajuan']) ?></code></p>
    </div>
    <div class="header-actions">
        <a href="<?= pengajuan_url($role) ?>" class="btn btn-outline">Kembali</a>
        <?php if ($role === 'mahasiswa' && submission_editable($submission['status'])): ?>
        <a href="<?= pengajuan_url('mahasiswa', $submission['id'] . '/edit') ?>" class="btn btn-outline">Edit</a>
        <?php endif; ?>
        <?php if ($role === 'mahasiswa' && in_array($submission['status'], ['draft', 'revisi'], true)): ?>
        <form action="<?= pengajuan_url('mahasiswa', $submission['id'] . '/submit') ?>" method="post" class="inline-form" onsubmit="return confirm('Ajukan pengajuan ini untuk review?')">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-primary">Ajukan Sekarang</button>
        </form>
        <?php endif; ?>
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

<div class="detail-grid">
    <div class="card">
        <div class="card-header">
            <h4>Informasi Pengajuan</h4>
            <span class="badge <?= status_badge_class($submission['status']) ?>"><?= esc(status_label($submission['status'])) ?></span>
        </div>
        <div class="card-body">
            <dl class="detail-list">
                <div class="detail-item">
                    <dt>Judul Karya</dt>
                    <dd><?= esc($submission['judul']) ?></dd>
                </div>
                <div class="detail-item">
                    <dt>Jenis HAKI</dt>
                    <dd><?= esc(jenis_haki_label($submission['jenis_haki'])) ?></dd>
                </div>
                <div class="detail-item">
                    <dt>Pemohon</dt>
                    <dd><?= esc($submission['pemohon_nama'] ?? session('nama')) ?> (<?= esc($submission['pemohon_nim'] ?? session('nim_nidn') ?? '-') ?>)</dd>
                </div>
                <?php if (! empty($submission['prodi_nama'])): ?>
                <div class="detail-item">
                    <dt>Program Studi</dt>
                    <dd><?= esc($submission['prodi_nama']) ?></dd>
                </div>
                <?php endif; ?>
                <?php if (! empty($submission['advisor_nama'])): ?>
                <div class="detail-item">
                    <dt>Dosen Reviewer</dt>
                    <dd><?= esc($submission['advisor_nama']) ?></dd>
                </div>
                <?php endif; ?>
                <div class="detail-item">
                    <dt>Deskripsi</dt>
                    <dd class="description"><?= nl2br(esc($submission['deskripsi'])) ?></dd>
                </div>
                <?php if (! empty($submission['catatan_revisi'])): ?>
                <div class="detail-item">
                    <dt>Catatan Revisi</dt>
                    <dd class="revision-note"><?= nl2br(esc($submission['catatan_revisi'])) ?></dd>
                </div>
                <?php endif; ?>
                <div class="detail-item">
                    <dt>Dibuat</dt>
                    <dd><?= esc(date('d M Y H:i', strtotime($submission['created_at']))) ?></dd>
                </div>
                <?php if (! empty($submission['submitted_at'])): ?>
                <div class="detail-item">
                    <dt>Diajukan</dt>
                    <dd><?= esc(date('d M Y H:i', strtotime($submission['submitted_at']))) ?></dd>
                </div>
                <?php endif; ?>
                <?php if (! empty($submission['approved_at'])): ?>
                <div class="detail-item">
                    <dt>Disetujui</dt>
                    <dd><?= esc(date('d M Y H:i', strtotime($submission['approved_at']))) ?></dd>
                </div>
                <?php endif; ?>
            </dl>
        </div>
    </div>

    <div class="side-column">
        <div class="card">
            <div class="card-header"><h4>Dokumen</h4></div>
            <div class="card-body">
                <?php if (! empty($submission['file_path'])): ?>
                <a href="<?= base_url($submission['file_path']) ?>" target="_blank" class="doc-link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    Download PDF
                </a>
                <?php else: ?>
                <p class="text-muted">Belum ada dokumen PDF.</p>
                <?php endif; ?>

                <?php if (! empty($submission['image_path'])): ?>
                <div class="image-preview">
                    <img src="<?= base_url($submission['image_path']) ?>" alt="Gambar pendukung">
                </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($role === 'admin'): ?>
        <div class="card">
            <div class="card-header"><h4>Inventori HAKI</h4></div>
            <div class="card-body">
                <?php if (! empty($inventoriExists) && ! empty($inventoriRow)): ?>
                    <p class="text-muted">Pengajuan ini sudah ada di inventori.</p>
                    <a href="<?= inventori_url((string) $inventoriRow['id']) ?>" class="btn btn-primary btn-block">Lihat di Inventori</a>
                <?php elseif (submission_inventory_eligible($submission['status'])): ?>
                    <p class="text-muted">Masukkan HAKI terdaftar ke arsip inventori kampus.</p>
                    <form action="<?= base_url('admin/pengajuan/' . $submission['id'] . '/inventori') ?>" method="post">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-primary btn-block">Masukkan ke Inventori</button>
                    </form>
                <?php else: ?>
                    <p class="text-muted">Set status ke <strong>Terdaftar DJKI</strong> atau <strong>Sertifikat Terbit</strong> untuk menambahkan ke inventori.</p>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($role === 'admin' || $role === 'dosen'): ?>
        <div class="card">
            <div class="card-header"><h4>Update Status</h4></div>
            <div class="card-body">
                <form action="<?= pengajuan_url($role, $submission['id'] . '/status') ?>" method="post" class="status-form">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label for="status">Status Pengajuan</label>
                        <select id="status" name="status" required>
                            <?php
                            $allowedStatuses = $role === 'admin'
                                ? ['diajukan', 'review_dosen', 'review_admin', 'revisi', 'disetujui', 'terdaftar_djki', 'sertifikat_terbit', 'ditolak']
                                : ['review_dosen', 'review_admin', 'revisi', 'ditolak'];
                            foreach ($allowedStatuses as $status):
                            ?>
                            <option value="<?= $status ?>" <?= $submission['status'] === $status ? 'selected' : '' ?>><?= esc(status_label($status)) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php if ($role === 'admin'): ?>
                    <div class="form-group">
                        <label class="checkbox-inline">
                            <input type="checkbox" name="auto_inventori" value="1" checked>
                            Otomatis tambahkan ke Inventori (jika status Terdaftar DJKI / Sertifikat Terbit)
                        </label>
                    </div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="catatan_revisi">Catatan</label>
                        <textarea id="catatan_revisi" name="catatan_revisi" rows="3" placeholder="Catatan review atau revisi..."><?= esc($submission['catatan_revisi'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Simpan Status</button>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-header"><h4>Riwayat</h4></div>
            <div class="card-body">
                <?php if (empty($logs)): ?>
                <p class="text-muted">Belum ada riwayat.</p>
                <?php else: ?>
                <ul class="timeline">
                    <?php foreach ($logs as $log): ?>
                    <li class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <strong><?= esc($log['actor_nama'] ?? 'Sistem') ?></strong>
                            <span><?= esc(status_label($log['new_status'])) ?></span>
                            <?php if (! empty($log['keterangan'])): ?>
                            <p><?= esc($log['keterangan']) ?></p>
                            <?php endif; ?>
                            <time><?= esc(date('d M Y H:i', strtotime($log['created_at']))) ?></time>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
