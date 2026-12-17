<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php $errors = session()->getFlashdata('errors') ?? []; ?>
<section class="auth-shell shell">
    <div class="auth-intro">
        <p class="eyebrow"><span class="status-dot"></span> PENYIAPAN PERTAMA</p>
        <h1>Buat akun<br><span>pengelola TAMIH.</span></h1>
        <p>Halaman ini hanya tersedia untuk membuat akun pertama. Setelah akun dibuat, setup akan otomatis ditutup.</p>
        <div class="auth-aside">
            <span class="aside-mark">1×</span>
            <div>
                <strong>Setup satu kali</strong>
                <span>Tidak ada kata sandi bawaan atau pendaftaran publik.</span>
            </div>
        </div>
    </div>
    <div class="auth-card">
        <div class="card-heading">
            <p class="eyebrow">AKUN PENGELOLA</p>
            <h2>Siapkan akun</h2>
            <p>Gunakan kata sandi unik dengan minimal 12 karakter.</p>
        </div>
        <?php if ($errors !== []): ?>
            <div class="form-errors" role="alert">
                <?php foreach ($errors as $error): ?>
                    <p><?= esc($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form action="<?= site_url('setup') ?>" method="post" class="auth-form">
            <?= csrf_field() ?>
            <label for="name">Nama</label>
            <input id="name" name="name" type="text" autocomplete="name" maxlength="100"
                   value="<?= esc(old('name') ?? '') ?>" required>

            <label for="email">Email</label>
            <input id="email" name="email" type="email" autocomplete="email" maxlength="190"
                   value="<?= esc(old('email') ?? '') ?>" required>

            <label for="password">Kata sandi</label>
            <input id="password" name="password" type="password" autocomplete="new-password" minlength="12" required>

            <label for="password_confirm">Ulangi kata sandi</label>
            <input id="password_confirm" name="password_confirm" type="password" autocomplete="new-password" minlength="12" required>

            <button class="button button-primary button-full" type="submit">Buat akun pengelola <span aria-hidden="true">&rarr;</span></button>
        </form>
    </div>
</section>
<?= $this->endSection() ?>
