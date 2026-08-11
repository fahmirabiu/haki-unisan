<?= $this->extend('layouts/admin_dashboard') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/inventori.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/css/submissions.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="inv-toolbar inv-no-print">
    <div>
        <h2 style="margin:0;font-size:1.25rem">Data HAKI Terdaftar</h2>
        <p style="margin:0.25rem 0 0;color:#64748b;font-size:0.9rem">Kelola arsip HAKI yang sudah terbit / terdaftar DJKI</p>
    </div>
    <a href="<?= inventori_url('create') ?>" class="ae-btn ae-btn--primary">+ Tambah Manual</a>
</div>

<form method="get" class="inv-filters inv-no-print" id="filterForm">
    <input type="search" name="q" value="<?= esc($filters['q'] ?? '') ?>" placeholder="Cari judul, no sertifikat, pemilik..." id="searchInput">
    <select name="faculty_id"><option value="">Semua Fakultas</option><?php foreach ($faculties as $fid => $fn): ?><option value="<?= $fid ?>" <?= ($filters['faculty_id'] ?? '') == $fid ? 'selected' : '' ?>><?= esc($fn) ?></option><?php endforeach; ?></select>
    <select name="study_program_id"><option value="">Semua Prodi</option><?php foreach ($programs as $pid => $pn): ?><option value="<?= $pid ?>" <?= ($filters['study_program_id'] ?? '') == $pid ? 'selected' : '' ?>><?= esc($pn) ?></option><?php endforeach; ?></select>
    <input type="number" name="year" placeholder="Tahun" value="<?= esc($filters['year'] ?? '') ?>" min="2000" max="2100">
    <select name="type"><option value="">Jenis HAKI</option><?php foreach (inventori_type_options() as $k => $l): ?><option value="<?= $k ?>" <?= ($filters['type'] ?? '') === $k ? 'selected' : '' ?>><?= esc($l) ?></option><?php endforeach; ?></select>
    <select name="status"><option value="">Status</option><?php foreach (inventori_status_options() as $k => $l): ?><option value="<?= $k ?>" <?= ($filters['status'] ?? '') === $k ? 'selected' : '' ?>><?= esc($l) ?></option><?php endforeach; ?></select>
    <select name="sort">
        <option value="issue_date" <?= ($filters['sort'] ?? '') === 'issue_date' ? 'selected' : '' ?>>Urut: Tgl Terbit</option>
        <option value="title" <?= ($filters['sort'] ?? '') === 'title' ? 'selected' : '' ?>>Urut: Judul</option>
        <option value="created_at" <?= ($filters['sort'] ?? '') === 'created_at' ? 'selected' : '' ?>>Urut: Dibuat</option>
    </select>
    <button type="submit" class="ae-btn ae-btn--outline">Terapkan Filter</button>
</form>

<form method="post" action="<?= inventori_url('bulk') ?>" id="bulkForm">
    <?= csrf_field() ?>
    <div class="inv-bulk-bar inv-no-print">
        <label><input type="checkbox" id="selectAll"> Pilih semua</label>
        <select name="bulk_action" required>
            <option value="">Bulk Action</option>
            <option value="download">Download Selected (ZIP)</option>
            <option value="export_excel">Export Excel (CSV)</option>
            <option value="export_pdf">Export PDF (Native)</option>
            <option value="print">Cetak Data</option>
            <option value="archive">Arsipkan</option>
        </select>
        <button type="submit" class="ae-btn ae-btn--primary">Jalankan</button>
    </div>

    <div class="inv-table-wrap">
        <table class="inv-table">
            <thead>
                <tr>
                    <th width="40"></th>
                    <th>No. Sertifikat</th>
                    <th>Judul</th>
                    <th>Jenis</th>
                    <th>Pemilik</th>
                    <th>Fakultas</th>
                    <th>Tahun</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($inventories)): ?>
                <tr><td colspan="9" style="text-align:center;padding:2rem;color:#64748b">Belum ada data inventori.</td></tr>
                <?php else: ?>
                <?php foreach ($inventories as $row): ?>
                <tr>
                    <td><input type="checkbox" name="ids[]" value="<?= $row['id'] ?>" class="row-check"></td>
                    <td><code><?= esc($row['certificate_number']) ?></code></td>
                    <td><?= esc($row['title']) ?></td>
                    <td><?= esc(inventori_type_label($row['type'])) ?></td>
                    <td><?= esc($row['owner_name']) ?></td>
                    <td><?= esc($row['faculty_nama'] ?? '-') ?></td>
                    <td><?= esc($row['issue_date'] ? date('Y', strtotime($row['issue_date'])) : '-') ?></td>
                    <td><span class="badge <?= inventori_status_badge($row['status']) ?>"><?= esc(inventori_status_label($row['status'])) ?></span></td>
                    <td class="inv-actions">
                        <a href="<?= inventori_url((string) $row['id']) ?>" class="ae-btn ae-btn--outline">Detail</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</form>

<div class="inv-no-print" style="margin-top:1rem"><?= $pager->links() ?></div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('selectAll')?.addEventListener('change', function () {
    document.querySelectorAll('.row-check').forEach(cb => { cb.checked = this.checked; });
});
let searchTimer;
document.getElementById('searchInput')?.addEventListener('input', function () {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => document.getElementById('filterForm').submit(), 450);
});
</script>
<?= $this->endSection() ?>
