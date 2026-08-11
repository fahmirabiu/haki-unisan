<?= $this->extend('layouts/admin_dashboard') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/inventori.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/submissions.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="inv-toolbar inv-no-print">
    <div>
        <h2 style="margin:0"><?= esc($item['title']) ?></h2>
        <p style="margin:0.25rem 0 0"><code><?= esc($item['certificate_number']) ?></code></p>
    </div>
    <div class="inv-actions">
        <a href="<?= inventori_url('data') ?>" class="ae-btn ae-btn--outline">Kembali</a>
        <a href="<?= inventori_url($item['id'] . '/edit') ?>" class="ae-btn ae-btn--outline">Edit</a>
        <a href="<?= inventori_url($item['id'] . '/export-pdf') ?>" class="ae-btn ae-btn--outline">Export PDF</a>
        <a href="<?= inventori_url($item['id'] . '/cetak') ?>" class="ae-btn ae-btn--outline" target="_blank">Cetak Browser</a>
        <a href="<?= inventori_url($item['id'] . '/download-sertifikat') ?>" class="ae-btn ae-btn--primary">Download Sertifikat</a>
        <a href="<?= inventori_url($item['id'] . '/download-semua') ?>" class="ae-btn ae-btn--primary">Download Semua</a>
        <form method="post" action="<?= inventori_url($item['id'] . '/delete') ?>" style="display:inline" onsubmit="return confirm('Hapus permanen inventori ini beserta semua file? Tindakan tidak dapat dibatalkan.');">
            <?= csrf_field() ?>
            <button type="submit" class="ae-btn" style="background:#dc2626;color:#fff;border:none">Hapus</button>
        </form>
    </div>
</div>

<div class="inv-detail-grid">
    <div>
        <div class="ae-panel" style="margin-bottom:1rem">
            <div class="ae-panel-head"><h3 class="ae-panel-title">Informasi HAKI</h3><span class="badge <?= inventori_status_badge($item['status']) ?>"><?= esc(inventori_status_label($item['status'])) ?></span></div>
            <dl class="detail-list" style="padding:0 1rem 1rem">
                <div class="detail-item"><dt>Jenis HAKI</dt><dd><?= esc(inventori_type_label($item['type'])) ?></dd></div>
                <div class="detail-item"><dt>Pemilik</dt><dd><?= esc($item['owner_name']) ?></dd></div>
                <div class="detail-item"><dt>Fakultas</dt><dd><?= esc($item['faculty_nama'] ?? '-') ?></dd></div>
                <div class="detail-item"><dt>Program Studi</dt><dd><?= esc($item['prodi_nama'] ?? '-') ?></dd></div>
                <div class="detail-item"><dt>Tanggal Terbit</dt><dd><?= esc($item['issue_date'] ? date('d M Y', strtotime($item['issue_date'])) : '-') ?></dd></div>
                <div class="detail-item"><dt>Masa Berlaku</dt><dd><?= esc($item['expired_date'] ? date('d M Y', strtotime($item['expired_date'])) : 'Tidak terbatas / belum diisi') ?></dd></div>
                <?php if (! empty($item['document_link'])): ?>
                <div class="detail-item"><dt>Link Dokumen</dt><dd><a href="<?= esc($item['document_link']) ?>" target="_blank" rel="noopener"><?= esc($item['document_link']) ?></a></dd></div>
                <?php endif; ?>
                <?php if (! empty($item['nomor_pengajuan'])): ?>
                <div class="detail-item"><dt>No. Pengajuan</dt><dd><code><?= esc($item['nomor_pengajuan']) ?></code></dd></div>
                <?php endif; ?>
            </dl>
        </div>

        <div class="ae-panel">
            <div class="ae-panel-head"><h3 class="ae-panel-title">Riwayat Pengajuan</h3></div>
            <div style="padding:0 1rem 1rem">
                <?php if (empty($logs)): ?>
                <p class="text-muted">Tidak ada riwayat terkait.</p>
                <?php else: ?>
                <ul class="timeline">
                    <?php foreach ($logs as $log): ?>
                    <li class="timeline-item">
                        <div class="timeline-dot"></div>
                        <div class="timeline-content">
                            <strong><?= esc($log['actor_nama'] ?? '-') ?></strong>
                            <span><?= esc(status_label($log['new_status'] ?? '')) ?></span>
                            <time><?= esc(date('d M Y H:i', strtotime($log['created_at']))) ?></time>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div>
        <div class="ae-panel" style="margin-bottom:1rem">
            <div class="ae-panel-head"><h3 class="ae-panel-title">Preview Sertifikat</h3></div>
            <div class="inv-preview">
                <?php if (! empty($item['certificate_file'])): ?>
                    <?php $ext = strtolower(pathinfo($item['certificate_file'], PATHINFO_EXTENSION)); ?>
                    <?php if ($ext === 'pdf'): ?>
                    <iframe src="<?= esc(inventori_file_url($item['certificate_file'])) ?>#toolbar=0"></iframe>
                    <?php else: ?>
                    <img src="<?= esc(inventori_file_url($item['certificate_file'])) ?>" alt="Sertifikat">
                    <?php endif; ?>
                <?php else: ?>
                <p style="padding:2rem;text-align:center;color:#64748b">Sertifikat belum diunggah.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="ae-panel">
            <div class="ae-panel-head"><h3 class="ae-panel-title">File Pendukung</h3></div>
            <ul class="inv-file-list" style="padding:0 1rem 1rem">
                <?php if (! empty($item['application_letter_file'])): ?>
                <li><span>Surat Pengajuan</span><a href="<?= esc(inventori_file_url($item['application_letter_file'])) ?>">Download</a></li>
                <?php endif; ?>
                <?php if (! empty($item['registration_proof_file'])): ?>
                <li><span>Bukti Pendaftaran</span><a href="<?= esc(inventori_file_url($item['registration_proof_file'])) ?>">Download</a></li>
                <?php endif; ?>
                <?php foreach ($item['supporting_files_list'] ?? [] as $sf): ?>
                <li><span>Dokumen Pendukung</span><a href="<?= esc(inventori_file_url($sf)) ?>">Download</a></li>
                <?php endforeach; ?>
                <?php if (empty($item['application_letter_file']) && empty($item['registration_proof_file']) && empty($item['supporting_files_list'])): ?>
                <li style="border:0;color:#64748b">Belum ada file pendukung.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
