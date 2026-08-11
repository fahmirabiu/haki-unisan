<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div class="form-header">
    <h2>Buat Akun Baru</h2>
    <p>Registrasi untuk Dosen & Mahasiswa UIG</p>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-error">
        <ul>
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form action="<?= base_url('register') ?>" method="post" class="auth-form">
    <?= csrf_field() ?>

    <div class="form-group">
        <label for="nama">Nama Lengkap</label>
        <input
            type="text"
            id="nama"
            name="nama"
            value="<?= esc(old('nama')) ?>"
            placeholder="Nama lengkap"
            required
        >
    </div>

    <div class="form-group">
        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            value="<?= esc(old('email')) ?>"
            placeholder="nama@uig.ac.id"
            required
        >
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="role">Role</label>
            <select id="role" name="role" required>
                <option value="">Pilih role</option>
                <option value="dosen" <?= old('role') === 'dosen' ? 'selected' : '' ?>>Dosen</option>
                <option value="mahasiswa" <?= old('role') === 'mahasiswa' ? 'selected' : '' ?>>Mahasiswa</option>
            </select>
        </div>
        <div class="form-group">
            <label for="nim_nidn">NIM / NIDN</label>
            <input
                type="text"
                id="nim_nidn"
                name="nim_nidn"
                value="<?= esc(old('nim_nidn')) ?>"
                placeholder="NIM atau NIDN"
                required
            >
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Min. 6 karakter"
                required
            >
        </div>
        <div class="form-group">
            <label for="password_confirm">Konfirmasi Password</label>
            <input
                type="password"
                id="password_confirm"
                name="password_confirm"
                placeholder="Ulangi password"
                required
            >
        </div>
    </div>

    <button type="submit" class="btn btn-primary btn-block">Daftar</button>
</form>

<div class="form-footer">
    <p>Sudah punya akun? <a href="<?= base_url('login') ?>">Masuk di sini</a></p>
</div>
<?= $this->endSection() ?>
