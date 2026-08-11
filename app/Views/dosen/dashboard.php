<?= $this->extend('layouts/dashboard') ?>

<?= $this->section('sidebar') ?>
<a href="<?= pengajuan_url('dosen') ?>" class="nav-item">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
    Review Pengajuan
</a>
<a href="#" class="nav-item">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
    Mahasiswa Bimbingan
</a>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="welcome-banner dosen-banner">
    <div>
        <h3>Halo, <?= esc(session('nama')) ?>!</h3>
        <p>Dashboard Dosen — NIDN: <?= esc(session('nim_nidn') ?? '-') ?></p>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon stat-blue">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        </div>
        <div>
            <span class="stat-value">0</span>
            <span class="stat-label">Pengajuan Review</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-green">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
        <div>
            <span class="stat-value">0</span>
            <span class="stat-label">Disetujui</span>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-orange">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div>
            <span class="stat-value">0</span>
            <span class="stat-label">Menunggu</span>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h4>Panel Dosen</h4>
    </div>
    <div class="card-body">
        <p>Sebagai dosen, Anda dapat mereview pengajuan HAKI dari mahasiswa bimbingan Anda.</p>
        <ul class="feature-list">
            <li>Review dan beri rekomendasi pengajuan HAKI</li>
            <li>Pantau status pengajuan mahasiswa bimbingan</li>
            <li>Ajukan HAKI atas nama penelitian dosen</li>
        </ul>
    </div>
</div>
<?= $this->endSection() ?>
