<?= $this->extend('layouts/admin_dashboard') ?>
<?php $isEdit = $item !== null; ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/inventori.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/submissions.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="inv-toolbar">
    <h2 style="margin:0"><?= $isEdit ? 'Edit Inventori HAKI' : 'Tambah Inventori HAKI' ?></h2>
    <a href="<?= inventori_url('data') ?>" class="ae-btn ae-btn--outline">Kembali</a>
</div>

<?php if (session()->getFlashdata('errors')): ?>
<div class="ae-alert ae-alert--error"><ul><?php foreach (session()->getFlashdata('errors') as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<div class="ae-panel">
    <form method="post" enctype="multipart/form-data" action="<?= $isEdit ? inventori_url($item['id'] . '/update') : inventori_url('store') ?>">
        <?= csrf_field() ?>
        <div class="submission-form form-grid" style="padding:1rem">
            <div class="form-group full-width">
                <label>No. Sertifikat *</label>
                <input type="text" name="certificate_number" value="<?= esc(old('certificate_number', $item['certificate_number'] ?? '')) ?>" required>
            </div>
            <div class="form-group full-width">
                <label>Judul HAKI *</label>
                <input type="text" name="title" value="<?= esc(old('title', $item['title'] ?? '')) ?>" required>
            </div>
            <div class="form-group">
                <label>Jenis HAKI *</label>
                <select name="type" required>
                    <?php foreach (inventori_type_options() as $k => $l): ?>
                    <option value="<?= $k ?>" <?= old('type', $item['type'] ?? '') === $k ? 'selected' : '' ?>><?= esc($l) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <?php foreach (inventori_status_options() as $k => $l): ?>
                    <option value="<?= $k ?>" <?= old('status', $item['status'] ?? 'aktif') === $k ? 'selected' : '' ?>><?= esc($l) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group full-width">
                <label>Nama Pemilik *</label>
                <input type="text" name="owner_name" value="<?= esc(old('owner_name', $item['owner_name'] ?? '')) ?>" required>
            </div>
            <div class="form-group">
                <label>Fakultas</label>
                <select name="faculty_id">
                    <option value="">—</option>
                    <?php foreach ($faculties as $fid => $fn): ?>
                    <option value="<?= $fid ?>" <?= old('faculty_id', $item['faculty_id'] ?? '') == $fid ? 'selected' : '' ?>><?= esc($fn) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Program Studi</label>
                <select name="study_program_id">
                    <option value="">—</option>
                    <?php foreach ($programs as $pid => $pn): ?>
                    <option value="<?= $pid ?>" <?= old('study_program_id', $item['study_program_id'] ?? '') == $pid ? 'selected' : '' ?>><?= esc($pn) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Tanggal Terbit *</label>
                <input type="date" name="issue_date" value="<?= esc(old('issue_date', $item['issue_date'] ?? date('Y-m-d'))) ?>" required>
            </div>
            <div class="form-group">
                <label>Masa Berlaku</label>
                <input type="date" name="expired_date" value="<?= esc(old('expired_date', $item['expired_date'] ?? '')) ?>">
            </div>
            <div class="form-group full-width">
                <label>Link Dokumen (opsional)</label>
                <input type="url" name="document_link" value="<?= esc(old('document_link', $item['document_link'] ?? '')) ?>" placeholder="https://">
            </div>
            <div class="form-group">
                <label>File Sertifikat <?= $isEdit ? '' : '*' ?></label>
                <input type="file" name="certificate_file" accept=".pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/jpeg,image/png,image/webp">
                <small class="text-muted">PDF atau gambar, maks. 5 MB</small>
            </div>
            <div class="form-group">
                <label>Surat Pengajuan</label>
                <input type="file" name="application_letter_file" accept=".pdf,.jpg,.jpeg,.png,.webp">
                <small class="text-muted">PDF atau gambar, maks. 5 MB</small>
            </div>
            <div class="form-group">
                <label>Bukti Pendaftaran</label>
                <input type="file" name="registration_proof_file" accept=".pdf,.jpg,.jpeg,.png,.webp">
                <small class="text-muted">PDF atau gambar, maks. 5 MB</small>
            </div>
            <div class="form-group full-width">
                <label>Dokumen Pendukung (boleh lebih dari satu)</label>
                <input type="file" name="supporting_files[]" multiple accept=".pdf,.jpg,.jpeg,.png,.webp">
                <small class="text-muted">Maks. 10 file, masing-masing 2 MB, format PDF/JPG/PNG/WebP</small>
            </div>
        </div>
        <div class="form-actions" style="padding:1rem;border-top:1px solid #e2e8f0">
            <button type="submit" class="ae-btn ae-btn--primary">Simpan</button>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
