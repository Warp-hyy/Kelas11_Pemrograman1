<?= $this->extend('auth/layout') ?>

<?= $this->section('content') ?>
<section class="auth-card account-card">
    <p class="auth-eyebrow">AKUN BOBOBOX</p>
    <h1>Hai, <?= esc($user['name']) ?>.</h1>
    <p class="auth-intro">Kamu berhasil masuk. Semoga perjalananmu menyenangkan.</p>
    <div class="account-details">
        <span>Email</span>
        <strong><?= esc($user['email']) ?></strong>
    </div>
    <?php if ($user['role'] === 'admin'): ?>
        <a class="auth-button admin-link" href="<?= site_url('pengguna') ?>">Buka panel admin <span aria-hidden="true">↗</span></a>
    <?php endif ?>
    <form method="post" action="<?= site_url('logout') ?>">
        <?= csrf_field() ?>
        <button class="text-button" type="submit">Keluar dari akun</button>
    </form>
</section>
<?= $this->endSection() ?>
