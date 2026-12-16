<?= $this->extend('auth/layout') ?>

<?= $this->section('content') ?>
<p class="auth-kicker">AKUN KELAS 1A</p>
<h2>Masuk</h2>
<p class="auth-subtitle">Masukkan email dan kata sandi akun Anda.</p>

<?php if ($message = session()->getFlashdata('success')): ?>
    <div class="auth-alert auth-alert-success"><?= esc($message) ?></div>
<?php endif ?>

<?php if ($message = session()->getFlashdata('error')): ?>
    <div class="auth-alert"><?= esc($message) ?></div>
<?php endif ?>

<?php if ($validation->getErrors() !== []): ?>
    <div class="auth-alert">
        <?php foreach ($validation->getErrors() as $error): ?>
            <p><?= esc($error) ?></p>
        <?php endforeach ?>
    </div>
<?php endif ?>

<form class="auth-form" action="<?= site_url('login') ?>" method="post">
    <?= csrf_field() ?>
    <label for="email">Email</label>
    <input id="email" name="email" type="email" maxlength="255" autocomplete="email" value="<?= esc($email) ?>" placeholder="nama@email.com" required>

    <label for="password">Kata sandi</label>
    <input id="password" name="password" type="password" maxlength="72" autocomplete="current-password" placeholder="Masukkan kata sandi" required>

    <button class="auth-submit" type="submit">Masuk <span aria-hidden="true">→</span></button>
</form>

<p class="auth-switch">Belum punya akun? <a href="<?= site_url('register') ?>">Daftar sekarang</a></p>
<a class="auth-mobile-back" href="<?= site_url('/') ?>">← Kembali ke landing page</a>
<?= $this->endSection() ?>
