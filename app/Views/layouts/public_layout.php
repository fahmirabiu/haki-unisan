<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Sentra HAKI UIG') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/public-enterprise.css') ?>">
    <?= $this->renderSection('styles') ?>
</head>
<body>
    <header class="pub-header">
        <div class="pub-container nav-wrap">
            <a href="<?= base_url('/') ?>" class="brand">
                <span class="brand-mark">H</span>
                <div>
                    <strong>Sentra HAKI UIG</strong>
                    <small>Universitas Ichsan Gorontalo</small>
                </div>
            </a>
            <nav class="nav-links">
                <a href="<?= base_url('/') ?>">Beranda</a>
                <a href="<?= base_url('/dashboard-public') ?>">Dashboard Publik</a>
                <a href="<?= base_url('/tentang-sentra-haki') ?>">Tentang</a>
                <a href="#kontak">Kontak</a>
            </nav>
            <a href="<?= base_url('/login') ?>" class="btn btn-outline">Login Internal</a>
        </div>
    </header>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="pub-footer" id="kontak">
        <div class="pub-container footer-grid">
            <div>
                <h4>Sentra HAKI UIG</h4>
                <p>Mendorong inovasi kampus menjadi kekayaan intelektual yang berdampak dan terlindungi.</p>
            </div>
            <div>
                <h5>Kontak</h5>
                <p>Email: sentrahaki@uig.ac.id</p>
                <p>Telp: (0435) 881234</p>
            </div>
            <div>
                <h5>Alamat</h5>
                <p>Jl. Ahmad Nadjamuddin No.17, Kota Gorontalo</p>
            </div>
        </div>
        <div class="pub-container footer-copy">© <?= date('Y') ?> Universitas Ichsan Gorontalo</div>
    </footer>

    <script>
        document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
            anchor.addEventListener('click', (e) => {
                const target = document.querySelector(anchor.getAttribute('href'));
                if (!target) return;
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });

        const counters = document.querySelectorAll('[data-counter]');
        if (counters.length > 0) {
            const io = new IntersectionObserver((entries, obs) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    const el = entry.target;
                    const target = Number(el.getAttribute('data-counter')) || 0;
                    const duration = 1300;
                    const start = performance.now();
                    const step = (now) => {
                        const p = Math.min((now - start) / duration, 1);
                        const eased = 1 - Math.pow(1 - p, 3);
                        el.textContent = Math.floor(target * eased).toLocaleString('id-ID');
                        if (p < 1) requestAnimationFrame(step);
                    };
                    requestAnimationFrame(step);
                    obs.unobserve(el);
                });
            }, { threshold: 0.35 });
            counters.forEach((c) => io.observe(c));
        }
    </script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
