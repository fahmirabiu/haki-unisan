<?= $this->extend('layouts/public_layout') ?>

<?= $this->section('content') ?>
<section class="section public-dash-head">
    <div class="pub-container">
        <span class="chip">Tentang Sentra HAKI</span>
        <h1 class="dash-title">Pusat Layanan Kekayaan Intelektual UIG</h1>
        <p class="dash-subtitle">Sentra HAKI UIG berperan sebagai simpul perlindungan, pendampingan, dan akselerasi inovasi sivitas akademika.</p>
    </div>
</section>

<section class="section">
    <div class="pub-container panel-grid">
        <article class="panel">
            <div class="section-head">
                <h3>Visi</h3>
            </div>
            <p class="long-text"><?= esc($data['about']['vision']) ?></p>
        </article>

        <article class="panel">
            <div class="section-head">
                <h3>Misi Strategis</h3>
            </div>
            <ul class="mission-list">
                <?php foreach ($data['about']['mission'] as $mission): ?>
                    <li><?= esc($mission) ?></li>
                <?php endforeach; ?>
            </ul>
        </article>
    </div>
</section>

<section class="section section-soft">
    <div class="pub-container panel">
        <div class="section-head">
            <h3>Layanan Utama Sentra HAKI</h3>
        </div>
        <div class="service-grid">
            <div>
                <h4>Klinik Konsultasi HKI</h4>
                <p>Pendampingan ide hingga dokumen pendaftaran HAKI.</p>
            </div>
            <div>
                <h4>Kurasi Inovasi</h4>
                <p>Penilaian potensi komersial, novelty, dan kesiapan hilirisasi.</p>
            </div>
            <div>
                <h4>Legal & Filing Support</h4>
                <p>Dukungan administrasi pendaftaran ke DJKI secara sistematis.</p>
            </div>
            <div>
                <h4>Monitoring Portofolio</h4>
                <p>Pemantauan status dan performa portofolio HAKI kampus.</p>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
