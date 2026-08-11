<?= $this->extend('layouts/admin_dashboard') ?>

<?= $this->section('styles') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/inventori.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="inv-toolbar">
    <div>
        <h2 style="margin:0">Laporan Inventori HAKI</h2>
        <p style="margin:0.25rem 0 0;color:#64748b">Rekap untuk BAN-PT, LAM, dan audit mutu internal</p>
    </div>
</div>

<div class="ae-panel" style="margin-bottom:1rem">
    <form method="get" action="<?= inventori_url('laporan/export') ?>" class="inv-filters" style="margin:0">
        <select name="faculty_id"><option value="">Semua Fakultas</option><?php foreach ($faculties as $fid => $fn): ?><option value="<?= $fid ?>"><?= esc($fn) ?></option><?php endforeach; ?></select>
        <input type="number" name="year" placeholder="Tahun" min="2000">
        <select name="type"><option value="">Jenis HAKI</option><?php foreach (inventori_type_options() as $k => $l): ?><option value="<?= $k ?>"><?= esc($l) ?></option><?php endforeach; ?></select>
        <select name="format">
            <option value="excel">Export Excel (CSV)</option>
            <option value="pdf">Export PDF (Native / Dompdf)</option>
            <option value="print">Cetak</option>
        </select>
        <button type="submit" class="ae-btn ae-btn--primary">Export Laporan</button>
    </form>
</div>

<div class="panel-grid" style="display:grid;grid-template-columns:1fr 1fr;gap:1rem">
    <div class="ae-panel">
        <h3 class="ae-panel-title" style="padding:1rem 1rem 0">Rekap per Fakultas</h3>
        <table class="inv-table">
            <thead><tr><th>Fakultas</th><th>Jumlah</th></tr></thead>
            <tbody>
                <?php foreach ($byFaculty as $row): ?>
                <tr><td><?= esc($row['label'] ?? 'Tanpa fakultas') ?></td><td><?= (int) $row['total'] ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="ae-panel">
        <h3 class="ae-panel-title" style="padding:1rem 1rem 0">Rekap per Jenis HAKI</h3>
        <table class="inv-table">
            <thead><tr><th>Jenis</th><th>Jumlah</th></tr></thead>
            <tbody>
                <?php foreach ($byType as $type => $count): if ($count === 0) continue; ?>
                <tr><td><?= esc(inventori_type_label($type)) ?></td><td><?= (int) $count ?></td></tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="ae-panel" style="margin-top:1rem">
    <h3 class="ae-panel-title" style="padding:1rem 1rem 0">Rekap per Tahun</h3>
    <div class="inv-chart-box" style="height:260px;padding:0 1rem 1rem"><canvas id="reportYearChart"></canvas></div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>window.__REP_YEAR__ = <?= json_encode($byYear, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('reportYearChart'), {
    type: 'bar',
    data: {
        labels: window.__REP_YEAR__.labels,
        datasets: [{ data: window.__REP_YEAR__.values, backgroundColor: 'rgba(34,197,94,0.45)', borderRadius: 6 }]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});
</script>
<?= $this->endSection() ?>
