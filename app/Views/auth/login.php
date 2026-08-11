<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div class="form-header">
    <h2>Selamat Datang</h2>
    <p>Masuk ke akun HAKI UIG Anda</p>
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

<form action="<?= base_url('login') ?>" method="post" class="auth-form">
    <?= csrf_field() ?>

    <div class="form-group">
        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            value="<?= esc(old('email')) ?>"
            placeholder="nama@uig.ac.id"
            required
            autofocus
        >
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Masukkan password"
            required
        >
    </div>

    <button type="submit" class="btn btn-primary btn-block">Masuk</button>
</form>

<div class="form-footer">
    <p>Belum punya akun? <a href="<?= base_url('register') ?>">Daftar sekarang</a></p>
</div>
<?= $this->endSection() ?>
