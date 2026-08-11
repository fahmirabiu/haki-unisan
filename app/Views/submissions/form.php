<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/submissions.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('sidebar') ?>
<a href="<?= pengajuan_url($role) ?>" class="nav-item">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
    Pengajuan HAKI
</a>
<?php if ($role === 'mahasiswa'): ?>
<a href="<?= pengajuan_url('mahasiswa', 'create') ?>" class="nav-item active">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
    Tambah Pengajuan
</a>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
    $isEdit = $submission !== null;
    $action = $isEdit
        ? pengajuan_url('mahasiswa', $submission['id'] . '/update')
        : pengajuan_url('mahasiswa', 'store');
?>

<div class="page-header">
    <div>
        <h3><?= $isEdit ? 'Edit Pengajuan HAKI' : 'Tambah Pengajuan HAKI' ?></h3>
        <p><?= $isEdit ? 'Perbarui data pengajuan HAKI Anda' : 'Isi formulir pengajuan HAKI baru' ?></p>
    </div>
    <a href="<?= pengajuan_url('mahasiswa') ?>" class="btn btn-outline">Kembali</a>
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
    <div class="card-body">
        <form action="<?= $action ?>" method="post" enctype="multipart/form-data" class="submission-form">
            <?= csrf_field() ?>

            <div class="form-grid">
                <div class="form-group full-width">
                    <label for="judul">Judul Karya <span class="required">*</span></label>
                    <input type="text" id="judul" name="judul" value="<?= esc(old('judul', $submission['judul'] ?? '')) ?>" placeholder="Masukkan judul karya HAKI" required>
                </div>

                <div class="form-group">
                    <label for="jenis_haki">Jenis HAKI <span class="required">*</span></label>
                    <select id="jenis_haki" name="jenis_haki" required>
                        <option value="">Pilih jenis HAKI</option>
                        <?php foreach (jenis_haki_options() as $value => $label): ?>
                        <option value="<?= $value ?>" <?= old('jenis_haki', $submission['jenis_haki'] ?? '') === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group full-width">
                    <label for="deskripsi">Deskripsi Karya <span class="required">*</span></label>
                    <textarea id="deskripsi" name="deskripsi" rows="5" placeholder="Jelaskan karya, manfaat, dan keunikan..." required><?= esc(old('deskripsi', $submission['deskripsi'] ?? '')) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="pdf_file">Dokumen PDF <?= $isEdit ? '' : '<span class="required">*</span>' ?></label>
                    <div class="file-upload">
                        <input type="file" id="pdf_file" name="pdf_file" accept=".pdf,application/pdf" <?= $isEdit ? '' : 'required' ?>>
                        <div class="file-upload-label">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="24" height="24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                            <span>Pilih file PDF (max 5MB)</span>
                        </div>
                    </div>
                    <?php if ($isEdit && ! empty($submission['file_path'])): ?>
                    <small class="file-current">File saat ini: <a href="<?= base_url($submission['file_path']) ?>" target="_blank">Lihat PDF</a></small>
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="image_file">Gambar Pendukung</label>
                    <div class="file-upload">
                        <input type="file" id="image_file" name="image_file" accept="image/jpeg,image/png,image/webp,image/jpg">
                        <div class="file-upload-label">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="24" height="24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                            <span>Pilih gambar JPG/PNG (max 2MB)</span>
                        </div>
                    </div>
                    <?php if ($isEdit && ! empty($submission['image_path'])): ?>
                    <small class="file-current">Gambar saat ini: <a href="<?= base_url($submission['image_path']) ?>" target="_blank">Lihat gambar</a></small>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-actions">
                <a href="<?= pengajuan_url('mahasiswa') ?>" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Draft' ?></button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.querySelectorAll('.file-upload input[type="file"]').forEach(input => {
        input.addEventListener('change', function () {
            const label = this.closest('.file-upload').querySelector('.file-upload-label span');
            if (this.files.length > 0) {
                label.textContent = this.files[0].name;
            }
        });
    });
</script>
<?= $this->endSection() ?>
