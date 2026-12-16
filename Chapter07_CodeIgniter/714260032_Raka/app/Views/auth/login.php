<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<section class="auth-shell shell">
    <div class="auth-intro">
        <p class="eyebrow"><span class="status-dot"></span> SELAMAT DATANG KEMBALI</p>
        <h1>Masuk dan<br><span>lanjutkan pekerjaan.</span></h1>
        <p>Gunakan akun TAMIH untuk membuka ringkasan operasional kapal.</p>
        <div class="auth-aside">
            <span class="aside-mark">T</span>
            <div>
                <strong>Data tersambung</strong>
                <span>Informasi dimuat dari database tamih.</span>
            </div>
        </div>
    </div>
    <div class="auth-card">
        <div class="card-heading">
            <p class="eyebrow">AKUN TAMIH</p>
            <h2>Masuk</h2>
            <p>Masukkan email dan kata sandi Anda.</p>
        </div>
        <?php if ($errors !== []): ?>
            <div class="form-errors" role="alert">
                <?php foreach ($errors as $error): ?>
                    <p><?= esc($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form action="<?= site_url('login') ?>" method="post" class="auth-form">
            <?= csrf_field() ?>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" autocomplete="username" maxlength="190"
                   value="<?= esc(old('email') ?? '') ?>" required>

            <label for="password">Kata sandi</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>

            <button class="button button-primary button-full" type="submit">Masuk <span aria-hidden="true">&rarr;</span></button>
        </form>
        <?php if ($setupAvailable): ?>
            <p class="auth-switch">Belum ada akun? <a href="<?= site_url('setup') ?>">Buat akun awal</a></p>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>
