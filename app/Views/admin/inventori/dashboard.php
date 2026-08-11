<?= $this->extend('layouts/admin_dashboard') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/inventori.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="ae-hero" style="margin-bottom:1.25rem">
    <div class="ae-hero-text">
        <h2 class="ae-hero-title">Dashboard Inventori HAKI</h2>
        <p class="ae-hero-desc">Arsip digital HAKI terdaftar untuk akreditasi, LPPM, IKU, dan monitoring institusi.</p>
    </div>
    <div class="ae-hero-meta">
        <a href="<?= inventori_url('data') ?>" class="ae-btn ae-btn--primary">Data HAKI Terdaftar</a>
    </div>
</section>

<div class="ae-kpi-grid">
    <article class="ae-kpi ae-kpi--cyan"><div class="ae-kpi-body"><span class="ae-kpi-label">Total Terdaftar</span><span class="ae-kpi-value"><?= number_format($stats['total']) ?></span></div></article>
    <article class="ae-kpi ae-kpi--violet"><div class="ae-kpi-body"><span class="ae-kpi-label">Hak Cipta</span><span class="ae-kpi-value"><?= number_format($stats['hak_cipta']) ?></span></div></article>
    <article class="ae-kpi ae-kpi--amber"><div class="ae-kpi-body"><span class="ae-kpi-label">Paten</span><span class="ae-kpi-value"><?= number_format($stats['paten']) ?></span></div></article>
    <article class="ae-kpi ae-kpi--emerald"><div class="ae-kpi-body"><span class="ae-kpi-label">Status Aktif</span><span class="ae-kpi-value"><?= number_format($stats['aktif']) ?></span></div></article>
</div>

<div class="ae-charts-row">
    <div class="ae-panel ae-panel--chartjs">
        <div class="ae-panel-head"><div><h3 class="ae-panel-title">Per Fakultas</h3></div></div>
        <div class="inv-chart-box"><canvas id="invFacultyChart"></canvas></div>
    </div>
    <div class="ae-panel ae-panel--chartjs">
        <div class="ae-panel-head"><div><h3 class="ae-panel-title">Per Tahun Terbit</h3></div></div>
        <div class="inv-chart-box"><canvas id="invYearChart"></canvas></div>
    </div>
</div>

<div class="ae-panel ae-panel--chartjs" style="margin-top:1rem">
    <div class="ae-panel-head"><div><h3 class="ae-panel-title">Jenis HAKI</h3></div></div>
    <div class="inv-chart-box inv-chart-box--sm"><canvas id="invTypeChart"></canvas></div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>window.__INV_CHARTS__ = <?= json_encode($charts, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const d = window.__INV_CHARTS__;
    if (!d || typeof Chart === 'undefined') return;
    const font = { family: "'Plus Jakarta Sans', sans-serif" };
    new Chart(document.getElementById('invFacultyChart'), {
        type: 'bar',
        data: { labels: d.faculty.labels, datasets: [{ data: d.faculty.values, backgroundColor: 'rgba(99,102,241,0.5)', borderRadius: 6 }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
    new Chart(document.getElementById('invYearChart'), {
        type: 'line',
        data: { labels: d.year.labels, datasets: [{ data: d.year.values, borderColor: '#0891b2', fill: true, backgroundColor: 'rgba(8,145,178,0.12)', tension: 0.35 }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
    });
    new Chart(document.getElementById('invTypeChart'), {
        type: 'doughnut',
        data: { labels: d.type.labels, datasets: [{ data: d.type.values, backgroundColor: ['#6366f1','#22c55e','#f59e0b','#ec4899','#64748b'] }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { font } } } }
    });
});
</script>
<?= $this->endSection() ?>
