<?= $this->extend('auth/layout') ?>

<?= $this->section('content') ?>
<section class="auth-card">
    <p class="auth-eyebrow">SELAMAT DATANG KEMBALI</p>
    <h1>Masuk ke akunmu.</h1>
    <p class="auth-intro">Lanjutkan perjalanan dan temukan ruang untuk beristirahat.</p>

    <?php if ($error = session()->getFlashdata('error')): ?>
        <div class="form-alert" role="alert"><?= esc($error) ?></div>
    <?php endif ?>
    <?php if ($errors = session()->getFlashdata('errors')): ?>
        <div class="form-alert" role="alert">
            <ul><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach ?></ul>
        </div>
    <?php endif ?>
    <?php if ($success = session()->getFlashdata('success')): ?>
        <div class="form-success" role="status"><?= esc($success) ?></div>
    <?php endif ?>

    <form method="post" action="<?= site_url('login') ?>" class="auth-form">
        <?= csrf_field() ?>
        <label>
            <span>Email</span>
            <input type="email" name="email" maxlength="60" required autocomplete="email" value="<?= esc(old('email', ''), 'attr') ?>">
        </label>
        <label>
            <span>Kata sandi</span>
            <input type="password" name="password" maxlength="72" required autocomplete="current-password">
        </label>
        <button class="auth-button" type="submit">Masuk <span aria-hidden="true">↗</span></button>
    </form>

    <p class="auth-switch">Belum punya akun? <a href="<?= site_url('register') ?>">Daftar sekarang</a></p>
</section>
<?= $this->endSection() ?>
