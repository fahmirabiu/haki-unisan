<?= $this->extend('layouts/admin_dashboard') ?>

<?= $this->section('content') ?>
<section class="ae-hero">
    <div class="ae-hero-text">
        <h2 class="ae-hero-title">Selamat datang, <?= esc(session('nama')) ?></h2>
        <p class="ae-hero-desc">Ringkasan operasional sistem HAKI Universitas Ichsan Gorontalo — pantau pengajuan, pipeline review, dan aktivitas terbaru.</p>
    </div>
    <div class="ae-hero-meta">
        <span class="ae-hero-date"><?= esc(date('l, d F Y')) ?></span>
        <a href="<?= pengajuan_url('admin') ?>" class="ae-btn ae-btn--primary">Kelola pengajuan</a>
    </div>
</section> 

<div class="ae-kpi-grid">
    <article class="ae-kpi ae-kpi--cyan">
        <div class="ae-kpi-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
        </div>
        <div class="ae-kpi-body">
            <span class="ae-kpi-label">Total pengajuan</span>
            <span class="ae-kpi-value"><?= number_format((int) ($stats['total_submissions'] ?? 0)) ?></span>
            <span class="ae-kpi-hint">Semua waktu</span>
        </div>
    </article>
    <article class="ae-kpi ae-kpi--violet">
        <div class="ae-kpi-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
        <div class="ae-kpi-body">
            <span class="ae-kpi-label">Disetujui</span>
            <span class="ae-kpi-value"><?= number_format((int) ($stats['approved'] ?? 0)) ?></span>
            <span class="ae-kpi-hint">Status final positif</span>
        </div>
    </article>
    <article class="ae-kpi ae-kpi--amber">
        <div class="ae-kpi-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div class="ae-kpi-body">
            <span class="ae-kpi-label">Dalam proses</span>
            <span class="ae-kpi-value"><?= number_format((int) ($stats['pipeline'] ?? 0)) ?></span>
            <span class="ae-kpi-hint">Review & revisi</span>
        </div>
    </article>
    <article class="ae-kpi ae-kpi--emerald">
        <div class="ae-kpi-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        </div>
        <div class="ae-kpi-body">
            <span class="ae-kpi-label">Pengguna</span>
            <span class="ae-kpi-value"><?= number_format((int) ($stats['total_users'] ?? 0)) ?></span>
            <span class="ae-kpi-hint">Terdaftar di sistem</span>
        </div>
    </article>
</div>

<div class="ae-charts-row">
    <div class="ae-panel ae-panel--chartjs">
        <div class="ae-panel-head">
            <div>
                <h3 class="ae-panel-title">Pengajuan per bulan</h3>
                <p class="ae-panel-sub">6 bulan terakhir (Chart.js)</p>
            </div>
            <span class="ae-chip">Chart.js</span>
        </div>
        <div class="ae-chart-canvas-wrap">
            <canvas id="chartPengajuanBulanan" aria-label="Grafik jumlah pengajuan per bulan"></canvas>
        </div>
    </div>

    <div class="ae-panel ae-panel--chartjs">
        <div class="ae-panel-head">
            <div>
                <h3 class="ae-panel-title">Status pengajuan</h3>
                <p class="ae-panel-sub">Distribusi semua status</p>
            </div>
        </div>
        <div class="ae-chart-canvas-wrap ae-chart-canvas-wrap--doughnut">
            <canvas id="chartStatusPengajuan" aria-label="Grafik status pengajuan"></canvas>
        </div>
    </div>
</div>

<div class="ae-charts-row ae-charts-row--full">
    <div class="ae-panel ae-panel--chartjs">
        <div class="ae-panel-head">
            <div>
                <h3 class="ae-panel-title">Fakultas paling aktif</h3>
                <p class="ae-panel-sub">Berdasarkan jumlah pengajuan per fakultas pemohon</p>
            </div>
        </div>
        <div class="ae-chart-canvas-wrap ae-chart-canvas-wrap--horizontal">
            <canvas id="chartFakultasAktif" aria-label="Grafik pengajuan per fakultas"></canvas>
        </div>
    </div>
</div>

<div class="ae-panel ae-panel--activity">
    <div class="ae-panel-head">
        <div>
            <h3 class="ae-panel-title">Aktivitas terbaru</h3>
            <p class="ae-panel-sub">Log sistem pengajuan</p>
        </div>
        <a href="<?= pengajuan_url('admin') ?>" class="ae-link">Lihat semua pengajuan →</a>
    </div>
    <?php if (empty($recentActivity)): ?>
        <div class="ae-empty">Belum ada aktivitas log.</div>
    <?php else: ?>
        <ul class="ae-activity-list">
            <?php foreach ($recentActivity as $log): ?>
                <?php
                $actionLabel = match ($log['action'] ?? '') {
                    'created'              => 'Pengajuan dibuat',
                    'updated'              => 'Data diperbarui',
                    'submitted'            => 'Diajukan',
                    'reviewed'             => 'Direview',
                    'revision_requested'   => 'Revisi diminta',
                    'approved'             => 'Disetujui',
                    'rejected'             => 'Ditolak',
                    default                => $log['action'] ?? 'Aktivitas',
                };
                ?>
                <li class="ae-activity-item">
                    <div class="ae-activity-dot"></div>
                    <div class="ae-activity-body">
                        <div class="ae-activity-top">
                            <strong><?= esc($actionLabel) ?></strong>
                            <time datetime="<?= esc($log['created_at'] ?? '') ?>"><?= esc(date('d M H:i', strtotime($log['created_at'] ?? 'now'))) ?></time>
                        </div>
                        <p class="ae-activity-meta">
                            <?= esc($log['actor_nama'] ?? '-') ?>
                            <?php if (! empty($log['nomor_pengajuan'])): ?>
                                · <span class="ae-mono"><?= esc($log['nomor_pengajuan']) ?></span>
                            <?php endif; ?>
                        </p>
                        <?php if (! empty($log['submission_judul'])): ?>
                            <p class="ae-activity-title"><?= esc($log['submission_judul']) ?></p>
                        <?php endif; ?>
                        <?php if (! empty($log['keterangan'])): ?>
                            <?php $ket = (string) $log['keterangan']; ?>
                            <p class="ae-activity-note"><?= esc(strlen($ket) > 140 ? substr($ket, 0, 140) . '…' : $ket) ?></p>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
window.__ADMIN_CHARTS__ = <?= json_encode($chartsPayload ?? ['monthly' => ['labels' => [], 'values' => []], 'status' => ['labels' => [], 'values' => []], 'faculty' => ['labels' => [], 'values' => []]], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" crossorigin="anonymous"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const d = window.__ADMIN_CHARTS__;
    if (!d || typeof Chart === 'undefined') return;

    const font = { family: "'Plus Jakarta Sans', system-ui, sans-serif" };

    const elBulan = document.getElementById('chartPengajuanBulanan');
    if (elBulan) {
        new Chart(elBulan, {
            type: 'bar',
            data: {
                labels: d.monthly.labels,
                datasets: [{
                    label: 'Jumlah pengajuan',
                    data: d.monthly.values,
                    borderRadius: 8,
                    backgroundColor: 'rgba(99, 102, 241, 0.35)',
                    borderColor: 'rgb(99, 102, 241)',
                    borderWidth: 1.5,
                    hoverBackgroundColor: 'rgba(99, 102, 241, 0.55)',
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 900, easing: 'easeOutQuart' },
                plugins: {
                    legend: { labels: { font, color: '#475569' } },
                    tooltip: { backgroundColor: '#0f172a', titleFont: font, bodyFont: font },
                },
                scales: {
                    x: { grid: { display: false }, ticks: { font, color: '#64748b', maxRotation: 45, minRotation: 0 } },
                    y: { beginAtZero: true, ticks: { font, color: '#64748b', precision: 0 }, grid: { color: 'rgba(148, 163, 184, 0.2)' } },
                },
            },
        });
    }

    const elStatus = document.getElementById('chartStatusPengajuan');
    if (elStatus) {
        new Chart(elStatus, {
            type: 'doughnut',
            data: {
                labels: d.status.labels,
                datasets: [{
                    data: d.status.values,
                    backgroundColor: ['#64748b', '#3b82f6', '#f59e0b', '#8b5cf6', '#eab308', '#22c55e', '#f43f5e'],
                    hoverOffset: 10,
                    borderWidth: 2,
                    borderColor: '#ffffff',
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '58%',
                animation: { animateRotate: true, duration: 1000, easing: 'easeOutQuart' },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { font, color: '#475569', boxWidth: 10, padding: 10, usePointStyle: true },
                    },
                    tooltip: { backgroundColor: '#0f172a', titleFont: font, bodyFont: font },
                },
            },
        });
    }

    const elFak = document.getElementById('chartFakultasAktif');
    if (elFak) {
        new Chart(elFak, {
            type: 'bar',
            data: {
                labels: d.faculty.labels,
                datasets: [{
                    label: 'Pengajuan',
                    data: d.faculty.values,
                    borderRadius: 6,
                    backgroundColor: 'rgba(34, 211, 238, 0.28)',
                    borderColor: 'rgb(14, 165, 233)',
                    borderWidth: 1,
                    hoverBackgroundColor: 'rgba(34, 211, 238, 0.45)',
                }],
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                animation: { duration: 900, easing: 'easeOutQuart' },
                plugins: {
                    legend: { display: false },
                    tooltip: { backgroundColor: '#0f172a', titleFont: font, bodyFont: font },
                },
                scales: {
                    x: { beginAtZero: true, ticks: { font, color: '#64748b', precision: 0 }, grid: { color: 'rgba(148, 163, 184, 0.2)' } },
                    y: { ticks: { font, color: '#475569' }, grid: { display: false } },
                },
            },
        });
    }
});
</script>
<?= $this->endSection() ?>
