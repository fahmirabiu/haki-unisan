<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('sidebar') ?>
<a href="<?= pengajuan_url('mahasiswa', 'create') ?>" class="nav-item">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
    Ajukan HAKI Baru
</a>
<a href="<?= pengajuan_url('mahasiswa') ?>" class="nav-item">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
    Pengajuan Saya
</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="welcome-banner mhs-banner">
    <div>
        <h3>Halo, <?= esc(session('nama')) ?>!</h3>
        <p>Dashboard Mahasiswa — NIM: <?= esc(session('nim_nidn') ?? '-') ?></p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon stat-blue">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        </div>
        <div>
            <span class="stat-value"><?= esc($total ?? 0) ?></span>
            <span class="stat-label">Pengajuan Saya</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-green">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
        <div>
            <span class="stat-value"><?= esc($approved ?? 0) ?></span>
            <span class="stat-label">Disetujui</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-orange">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div>
            <span class="stat-value"><?= esc($inProgress ?? 0) ?></span>
            <span class="stat-label">Dalam Proses</span>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h4>Panel Mahasiswa</h4>
    </div>
    <div class="card-body">
        <p>Ajukan dan pantau status Hak Kekayaan Intelektual karya Anda melalui dashboard ini.</p>
        <ul class="feature-list">
            <li>Ajukan HAKI karya ilmiah, penelitian, atau inovasi</li>
            <li>Upload dokumen pendukung pengajuan</li>
            <li>Pantau status review dari dosen dan admin</li>
        </ul>
        <a href="<?= pengajuan_url('mahasiswa', 'create') ?>" class="btn btn-primary" style="margin-top:1rem;display:inline-flex;">+ Ajukan HAKI Baru</a>
    </div>
</div>
<?= $this->endSection() ?>
