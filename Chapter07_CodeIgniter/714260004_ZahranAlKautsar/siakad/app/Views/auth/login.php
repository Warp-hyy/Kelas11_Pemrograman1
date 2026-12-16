<h1>Masuk</h1>
<p class="subtitle">Masukkan email dan password akun Anda.</p>

<?php if ($errors !== []): ?>
    <div class="error-list">
        <strong>Gagal masuk.</strong>
        <ul><?php foreach ($errors as $error): ?><li><?= esc($error) ?></li><?php endforeach ?></ul>
    </div>
<?php endif ?>

<form method="post" action="<?= site_url('login') ?>">
    <?= csrf_field() ?>
    <div class="field">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" maxlength="254" value="<?= esc(session()->getFlashdata('oldEmail') ?? '', 'attr') ?>" autocomplete="email" required>
    </div>
    <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
    </div>
    <button class="button" type="submit">Masuk</button>
</form>
<p class="switch">Belum punya akun? <a href="<?= site_url('register') ?>">Daftar sekarang</a></p>
