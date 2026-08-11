<?= $this->extend('layouts/public_layout') ?>

<?= $this->section('content') ?>
<section class="hero-section">
    <div class="pub-container hero-grid">
        <div>
            <span class="chip">Sentra HAKI Universitas Ichsan Gorontalo</span>
            <h1>Mengakselerasi Inovasi Kampus Menjadi Kekayaan Intelektual Bernilai Tinggi</h1>
            <p>Portal publik untuk memantau capaian HAKI, progres inovasi, dan kontribusi fakultas dalam ekosistem riset serta hilirisasi kampus.</p>
            <div class="hero-actions">
                <a href="<?= base_url('/dashboard-public') ?>" class="btn btn-primary">Lihat Dashboard Publik</a>
                <a href="<?= base_url('/tentang-sentra-haki') ?>" class="btn btn-ghost">Tentang Sentra HAKI</a>
            </div>
        </div>
        <div class="glass-card">
            <h3>Snapshot Capaian</h3>
            <div class="mini-kpi">
                <div><span data-counter="<?= esc($data['kpis']['total_haki']) ?>">0</span><small>Total HAKI</small></div>
                <div><span data-counter="<?= esc($data['kpis']['approved_haki']) ?>">0</span><small>Disetujui</small></div>
                <div><span data-counter="<?= esc($data['target_progress']['percent']) ?>">0</span><small>% Target Tercapai</small></div>
            </div>
            <div class="progress-wrap">
                <div class="progress-label">
                    <span>Target Tahunan <?= esc($data['target_progress']['target_year']) ?></span>
                    <strong><?= esc($data['target_progress']['percent']) ?>%</strong>
                </div>
                <div class="progress-bar">
                    <div style="width: <?= esc($data['target_progress']['percent']) ?>%"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="pub-container">
        <div class="section-head">
            <h2>Statistik Total HAKI</h2>
            <p>Ringkasan indikator utama kinerja sentra HAKI.</p>
        </div>
        <div class="stats-grid">
            <article class="stat-card">
                <h4>Total Pengajuan HAKI</h4>
                <strong data-counter="<?= esc($data['kpis']['total_haki']) ?>">0</strong>
            </article>
            <article class="stat-card">
                <h4>HAKI Disetujui</h4>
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
    </div>
</section>

<section class="section section-soft">
    <div class="pub-container panel-grid">
        <article class="panel">
            <div class="section-head">
                <h3>Recent HAKI</h3>
                <p>Pembaruan pengajuan terkini.</p>
            </div>
            <ul class="recent-list">
                <?php foreach ($data['recent_haki'] as $item): ?>
                    <li>
                        <div>
                            <strong><?= esc($item['title']) ?></strong>
                            <small><?= esc($item['faculty']) ?> · <?= esc($item['type']) ?></small>
                        </div>
                        <span><?= esc(date('d M', strtotime($item['date']))) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </article>

        <article class="panel">
            <div class="section-head">
                <h3>Showcase Inovasi Kampus</h3>
                <p>Inovasi unggulan dalam fase penguatan HAKI.</p>
            </div>
            <div class="showcase-list">
                <?php foreach ($data['showcase'] as $item): ?>
                    <div class="showcase-item">
                        <span class="badge"><?= esc($item['badge']) ?></span>
                        <h4><?= esc($item['title']) ?></h4>
                        <p><?= esc($item['desc']) ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </article>
    </div>
</section>

<section class="section">
    <div class="pub-container cta">
        <div>
            <h3>Executive Dashboard Publik</h3>
            <p>Akses grafik perkembangan HAKI, ranking fakultas, dan jenis HAKI terbanyak dalam satu halaman.</p>
        </div>
        <a href="<?= base_url('/dashboard-public') ?>" class="btn btn-primary">Buka Dashboard Publik</a>
    </div>
</section>
<?= $this->endSection() ?>
