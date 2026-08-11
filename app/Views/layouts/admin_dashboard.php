<?php
$uriPath = uri_string();
$isAdminDash = $uriPath === 'admin/dashboard';
$isAdminPeng = str_starts_with($uriPath, 'admin/pengajuan');
$isInventori = str_starts_with($uriPath, 'admin/inventori');
$isInvDash   = $uriPath === 'admin/inventori';
$isInvData   = $uriPath === 'admin/inventori/data';
$isInvLaporan = $uriPath === 'admin/inventori/laporan' || str_starts_with($uriPath, 'admin/inventori/laporan/');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Admin — HAKI UIG') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/admin-enterprise.css') ?>">
    <?= $this->renderSection('styles') ?>
</head>
<body class="ae-body">
    <div class="ae-app">
        <aside class="ae-sidebar" id="aeSidebar" aria-label="Navigasi admin">
            <div class="ae-sidebar-brand">
                <div class="image-logo">
                    <img src="<?= base_url('assets/css/images/logo-uig.png') ?>" alt="Logo UIG" class="ae-logo" width="60" height="60">    
                </div>
                <div class="ae-brand">
                    <span class="ae-brand-title">HAKI UIG</span>
                    <span class="ae-brand-sub">Enterprise Console</span>
                </div>
            </div>

            <nav class="ae-nav">
                <span class="ae-nav-label">Menu</span>
                <a href="<?= base_url('admin/dashboard') ?>" class="ae-nav-item <?= $isAdminDash ? 'is-active' : '' ?>">
                    <span class="ae-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg></span>
                    <span>Dashboard</span>
                </a>
                <a href="<?= pengajuan_url('admin') ?>" class="ae-nav-item <?= $isAdminPeng ? 'is-active' : '' ?>">
                    <span class="ae-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></span>
                    <span>Pengajuan HAKI</span>
                </a>
                <span class="ae-nav-label" style="margin-top:0.5rem">Inventori HAKI</span>
                <a href="<?= inventori_url() ?>" class="ae-nav-item <?= $isInvDash ? 'is-active' : ($isInventori && ! $isInvData && ! $isInvLaporan ? 'is-active' : '') ?>">
                    <span class="ae-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M4 4.5A2.5 2.5 0 016.5 7H20"/><path d="M6.5 7v10"/></svg></span>
                    <span>Inventori HAKI</span>
                </a>
                <a href="<?= inventori_url('data') ?>" class="ae-nav-item <?= $isInvData ? 'is-active' : '' ?>">
                    <span class="ae-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 12h6M9 16h6M9 8h6"/><path d="M5 4h14a2 2 0 012 2v14l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2z"/></svg></span>
                    <span>Data HAKI Terdaftar</span>
                </a>
                <a href="<?= inventori_url('laporan') ?>" class="ae-nav-item <?= $isInvLaporan ? 'is-active' : '' ?>">
                    <span class="ae-nav-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20V10"/><path d="M18 20V4"/><path d="M6 20v-4"/></svg></span>
                    <span>Laporan Inventori</span>
                </a>
            </nav>

            <div class="ae-sidebar-footer">
                <div class="ae-user-card">
                    <div class="ae-user-avatar"><?= strtoupper(substr((string) session('nama'), 0, 1)) ?></div>
                    <div class="ae-user-meta">
                        <strong><?= esc(session('nama')) ?></strong>
                        <span><?= esc(session('email')) ?></span>
                    </div>
                </div>
                <a href="<?= base_url('logout') ?>" class="ae-btn-logout">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="18" height="18"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Keluar
                </a>
            </div>
        </aside>

        <div class="ae-sidebar-overlay" id="aeSidebarOverlay" hidden></div>

        <div class="ae-main">
            <header class="ae-topbar">
                <button type="button" class="ae-menu-btn" id="aeMenuToggle" aria-label="Buka menu">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="22" height="22"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
                </button>
                <div class="ae-topbar-title">
                    <h1><?= esc($title ?? 'Dashboard') ?></h1>
                    <p class="ae-breadcrumb">Admin · Universitas Ichsan Gorontalo</p>
                </div>
                <div class="ae-topbar-actions">
                    <span class="ae-pill ae-pill--admin"><?= esc(role_label(session('role'))) ?></span>
                </div>
            </header>

            <main class="ae-content">
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="ae-alert ae-alert--success"><?= esc(session()->getFlashdata('success')) ?></div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="ae-alert ae-alert--error"><?= esc(session()->getFlashdata('error')) ?></div>
                <?php endif; ?>

                <?= $this->renderSection('content') ?>
            </main>
        </div>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('aeSidebar');
            const overlay = document.getElementById('aeSidebarOverlay');
            const toggle = document.getElementById('aeMenuToggle');
            function openNav() {
                sidebar.classList.add('is-open');
                overlay.hidden = false;
                requestAnimationFrame(() => overlay.classList.add('is-visible'));
            }
            function closeNav() {
                sidebar.classList.remove('is-open');
                overlay.classList.remove('is-visible');
                setTimeout(() => { overlay.hidden = true; }, 220);
            }
            toggle?.addEventListener('click', openNav);
            overlay?.addEventListener('click', closeNav);
            window.addEventListener('resize', () => { if (window.innerWidth > 1024) closeNav(); });
        })();
    </script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
