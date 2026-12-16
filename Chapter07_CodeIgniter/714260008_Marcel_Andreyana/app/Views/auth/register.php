<?= $this->extend('auth/layout') ?>

<?= $this->section('content') ?>
<section class="auth-card">
    <p class="auth-eyebrow">MULAI PERJALANANMU</p>
    <h1>Buat akun Bobobox.</h1>
    <p class="auth-intro">Daftar untuk menjadi bagian dari perjalanan yang lebih nyaman.</p>

    <?php if ($errors = session()->getFlashdata('errors')): ?>
        <div class="form-alert" role="alert">
            <ul><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach ?></ul>
        </div>
    <?php endif ?>

    <form method="post" action="<?= site_url('register') ?>" class="auth-form">
        <?= csrf_field() ?>
        <label>
            <span>Nama</span>
            <input type="text" name="nama_pengguna" maxlength="60" required autocomplete="name" value="<?= esc(old('nama_pengguna', ''), 'attr') ?>">
        </label>
        <label>
            <span>Email</span>
            <input type="email" name="email" maxlength="60" required autocomplete="email" value="<?= esc(old('email', ''), 'attr') ?>">
        </label>
        <label>
            <span>Kata sandi</span>
            <input type="password" name="password" minlength="8" maxlength="72" required autocomplete="new-password">
            <small>Gunakan minimal 8 karakter.</small>
        </label>
        <label>
            <span>Konfirmasi kata sandi</span>
            <input type="password" name="password_confirmation" minlength="8" maxlength="72" required autocomplete="new-password">
        </label>
        <button class="auth-button" type="submit">Buat akun <span aria-hidden="true">↗</span></button>
    </form>

    <p class="auth-switch">Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk</a></p>
</section>
<?= $this->endSection() ?>
