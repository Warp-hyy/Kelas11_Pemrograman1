<h1>Daftar akun</h1>
<p class="subtitle">Lengkapi data berikut untuk membuat akun.</p>

<?php if ($errors !== []): ?>
    <div class="error-list">
        <strong>Periksa kembali data berikut:</strong>
        <ul><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach ?></ul>
    </div>
<?php endif ?>

<form method="post" action="<?= site_url('register') ?>">
    <?= csrf_field() ?>
    <div class="field">
        <label for="name">Nama lengkap</label>
        <input id="name" name="name" type="text" maxlength="150" value="<?= esc(session()->getFlashdata('oldName') ?? '', 'attr') ?>" autocomplete="name" required>
    </div>
    <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" maxlength="254" value="<?= esc(session()->getFlashdata('oldEmail') ?? '', 'attr') ?>" autocomplete="email" required>
    </div>
    <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
    </div>
    <div class="field">
        <label for="password_confirm">Konfirmasi password</label>
        <input id="password_confirm" name="password_confirm" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
    </div>
    <button class="button" type="submit">Daftar dan lanjutkan</button>
</form>
<p class="switch">Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk</a></p>
