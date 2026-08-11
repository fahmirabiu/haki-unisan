<?= $this->extend('layouts/public_layout') ?>

<?= $this->section('content') ?>
<section class="section public-dash-head">
    <div class="pub-container">
        <span class="chip">Dashboard Publik • Tanpa Login</span>
        <h1 class="dash-title">Executive Dashboard HAKI Universitas Ichsan Gorontalo</h1>
        <p class="dash-subtitle">Menampilkan perkembangan HAKI kampus berbasis data dummy untuk preview tampilan publik.</p>
    </div>
</section>

<section class="section">
    <div class="pub-container stats-grid">
        <article class="stat-card">
            <h4>Total HAKI</h4>
            <strong data-counter="<?= esc($data['kpis']['total_haki']) ?>">0</strong>
        </article>
        <article class="stat-card">
            <h4>Approved</h4>
            <strong data-counter="<?= esc($data['kpis']['approved_haki']) ?>">0</strong>
        </article>
        <article class="stat-card">
            <h4>Fakultas Aktif</h4>
            <strong data-counter="<?= esc($data['kpis']['active_faculty']) ?>">0</strong>
        </article>
        <article class="stat-card">
            <h4>Tim Inovasi</h4>
            <strong data-counter="<?= esc($data['kpis']['innovation_team']) ?>">0</strong>
        </article>
    </div>
</section>

<section class="section section-soft">
    <div class="pub-container chart-grid">
        <article class="panel">
            <div class="section-head">
                <h3>Grafik Perkembangan HAKI</h3>
                <p>Jumlah pengajuan per bulan.</p>
            </div>
            <div class="chart-box"><canvas id="publicGrowthChart"></canvas></div>
        </article>
        <article class="panel">
            <div class="section-head">
                <h3>Status Pengajuan</h3>
                <p>Distribusi status proses HAKI.</p>
            </div>
            <div class="chart-box chart-box-sm"><canvas id="publicStatusChart"></canvas></div>
        </article>
    </div>
</section>

<section class="section">
    <div class="pub-container panel-grid">
        <article class="panel">
            <div class="section-head">
                <h3>Ranking Fakultas Paling Aktif</h3>
                <p>Berdasarkan jumlah pengajuan HAKI.</p>
            </div>
            <div class="chart-box chart-box-lg"><canvas id="publicFacultyChart"></canvas></div>
        </article>

        <article class="panel">
            <div class="section-head">
                <h3>Jenis HAKI Terbanyak</h3>
                <p>Komposisi dominan jenis pendaftaran.</p>
            </div>
            <div class="type-list">
                <?php foreach ($data['top_types'] as $item): ?>
                    <div class="type-item">
                        <div class="type-head">
                            <strong><?= esc($item['name']) ?></strong>
                            <span><?= esc($item['count']) ?></span>
                        </div>
                        <div class="progress-bar">
                            <div style="width: <?= esc($item['percent']) ?>%"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="target-card">
                <h4>Progress Target Kampus</h4>
                <p><?= esc($data['target_progress']['current']) ?> / <?= esc($data['target_progress']['target_year']) ?> target tahunan</p>
                <div class="progress-bar">
                    <div style="width: <?= esc($data['target_progress']['percent']) ?>%"></div>
                </div>
                <strong><?= esc($data['target_progress']['percent']) ?>% tercapai</strong>
            </div>
        </article>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
window.__PUBLIC_DASHBOARD_DATA__ = <?= json_encode([
    'growth'  => $data['growth_chart'],
    'status'  => $data['status_chart'],
    'faculty' => [
        'labels' => array_map(static fn($x) => $x['name'], $data['faculty_ranking']),
        'values' => array_map(static fn($x) => $x['count'], $data['faculty_ranking']),
    ],
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(() => {
    const payload = window.__PUBLIC_DASHBOARD_DATA__;
    if (!payload || typeof Chart === 'undefined') return;

    const font = { family: "'Plus Jakarta Sans', system-ui, sans-serif" };
    const gridColor = 'rgba(120, 130, 150, 0.20)';

    const growthEl = document.getElementById('publicGrowthChart');
    if (growthEl) {
        new Chart(growthEl, {
            type: 'line',
            data: {
                labels: payload.growth.labels,
                datasets: [{
                    label: 'Jumlah Pengajuan',
                    data: payload.growth.values,
                    fill: true,
                    tension: 0.35,
                    borderWidth: 2.5,
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.14)',
                    pointBackgroundColor: '#4f46e5',
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { labels: { font } } },
                scales: {
                    x: { ticks: { font }, grid: { display: false } },
                    y: { beginAtZero: true, ticks: { font, precision: 0 }, grid: { color: gridColor } },
                },
            },
        });
    }

    const statusEl = document.getElementById('publicStatusChart');
    if (statusEl) {
        new Chart(statusEl, {
            type: 'doughnut',
            data: {
                labels: payload.status.labels,
                datasets: [{
                    data: payload.status.values,
                    backgroundColor: ['#22c55e', '#3b82f6', '#f59e0b', '#64748b'],
                    borderWidth: 2,
                    borderColor: '#fff',
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '56%',
                plugins: {
                    legend: { position: 'bottom', labels: { font, usePointStyle: true } },
                },
            },
        });
    }

    const facultyEl = document.getElementById('publicFacultyChart');
    if (facultyEl) {
        new Chart(facultyEl, {
            type: 'bar',
            data: {
                labels: payload.faculty.labels,
                datasets: [{
                    data: payload.faculty.values,
                    label: 'Total Pengajuan',
                    borderRadius: 8,
                    backgroundColor: 'rgba(8, 145, 178, 0.26)',
                    borderColor: '#0891b2',
                    borderWidth: 1.2,
                }],
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { beginAtZero: true, ticks: { font, precision: 0 }, grid: { color: gridColor } },
                    y: { ticks: { font }, grid: { display: false } },
                },
            },
        });
    }
})();
</script>
<?= $this->endSection() ?>
