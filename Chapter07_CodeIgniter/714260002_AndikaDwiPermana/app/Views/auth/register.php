<?= $this->extend('auth/layout') ?>

<?= $this->section('content') ?>
<p class="auth-kicker">AKUN KELAS 1A</p>
<h2>Buat akun</h2>
<p class="auth-subtitle">Daftar agar bisa masuk dan mengelola data mahasiswa.</p>

<?php if ($validation->getErrors() !== []): ?>
    <div class="auth-alert">
        <?php foreach ($validation->getErrors() as $error): ?>
            <p><?= esc($error) ?></p>
        <?php endforeach ?>
    </div>
<?php endif ?>

<form class="auth-form" action="<?= site_url('register') ?>" method="post">
    <?= csrf_field() ?>
    <label for="name">Nama lengkap</label>
    <input id="name" name="name" type="text" maxlength="100" autocomplete="name" value="<?= esc($input['name'] ?? '') ?>" placeholder="Nama Anda" required>

    <label for="email">Email</label>
    <input id="email" name="email" type="email" maxlength="255" autocomplete="email" value="<?= esc($input['email'] ?? '') ?>" placeholder="nama@email.com" required>

    <label for="password">Kata sandi</label>
    <input id="password" name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password" placeholder="Minimal 8 karakter" required>

    <label for="password_confirm">Konfirmasi kata sandi</label>
    <input id="password_confirm" name="password_confirm" type="password" minlength="8" maxlength="72" autocomplete="new-password" placeholder="Ulangi kata sandi" required>

    <button class="auth-submit" type="submit">Buat akun <span aria-hidden="true">→</span></button>
</form>

<p class="auth-switch">Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk</a></p>
<p class="auth-legal">Gunakan email yang aktif agar mudah saat masuk kembali.</p>
<?= $this->endSection() ?>
