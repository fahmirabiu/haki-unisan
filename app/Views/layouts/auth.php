<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'HAKI UIG') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/auth.css') ?>">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-brand">
            <div class="brand-content">
                <div class="brand-logo">
                    <svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="48" height="48" rx="12" fill="rgba(255,255,255,0.15)"/>
                        <path d="M14 32V16h6.5c3.3 0 5.5 2 5.5 5 0 2.2-1.2 3.8-3 4.5 2.5.6 4 2.5 4 5.2 0 3.5-2.5 5.3-6.2 5.3H14zm4-11.5h2.3c1.4 0 2.2-.7 2.2-1.8 0-1.1-.8-1.7-2.2-1.7H18v3.5zm0 8.5h2.8c1.6 0 2.5-.8 2.5-2.1 0-1.3-.9-2-2.5-2H18v4.1z" fill="white"/>
                        <path d="M28 32V16h8v3.5h-4v3.8h3.5v3.5H32v5.2H28z" fill="white"/>
                    </svg>
                </div>
                <h1>HAKI UIG</h1>
                <p>Sistem Manajemen Hak Kekayaan Intelektual</p>
                <p class="brand-sub">Universitas Ichsan Gorontalo</p>
                <ul class="brand-features">
                    <li>Pengajuan HAKI terintegrasi</li>
                    <li>Monitoring status real-time</li>
                    <li>Dashboard multi-role</li>
                </ul>
            </div>
        </div>

        <div class="auth-form-panel">
            <div class="auth-form-container">
                <?= $this->renderSection('content') ?>
            </div>
            <p class="auth-footer">&copy; <?= date('Y') ?> Universitas Ichsan Gorontalo</p>
        </div>
    </div>
</body>
</html>
