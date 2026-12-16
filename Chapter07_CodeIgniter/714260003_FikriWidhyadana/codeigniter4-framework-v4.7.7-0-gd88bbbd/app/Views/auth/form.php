<?php
$isRegister = $mode === 'register';
$isForgot = $mode === 'forgot';
$errors = session()->getFlashdata('errors') ?? [];
$error = session()->getFlashdata('error');
$action = $isRegister ? 'register' : ($isForgot ? 'forgot-password' : 'login');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $isRegister ? 'Daftar' : ($isForgot ? 'Lupa kata sandi' : 'Masuk') ?> | Portal Akademik Kelas 1A</title>
    <style>
        :root { font-family: Inter, "Segoe UI", Arial, sans-serif; color: #172033; background: #f3f6fb; }
        * { box-sizing: border-box; }
        body { display: grid; min-height: 100vh; margin: 0; grid-template-rows: auto 1fr auto; }
        .topbar { padding: 20px 24px; background: #102b50; }
        .brand { color: #fff; font-size: 14px; font-weight: 750; letter-spacing: .05em; text-decoration: none; }
        main { display: grid; place-items: center; padding: 38px 16px; }
        .card { width: min(100%, 440px); padding: 30px; border: 1px solid #e3e9f2; border-radius: 14px; background: #fff; box-shadow: 0 12px 36px rgb(26 47 78 / 7%); }
        .eyebrow { color: #1769d2; font-size: 12px; font-weight: 750; letter-spacing: .1em; text-transform: uppercase; }
        h1 { margin: 10px 0 8px; font-size: 30px; }
        .subtitle { margin: 0 0 24px; color: #64748b; line-height: 1.55; }
        .field { margin-bottom: 17px; }
        label { display: block; margin-bottom: 7px; color: #34445d; font-size: 14px; font-weight: 650; }
        input { width: 100%; min-height: 45px; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 7px; background: #fff; color: #172033; font: inherit; }
        input:focus { border-color: #1769d2; outline: 3px solid rgb(23 105 210 / 15%); }
        .help { margin: 6px 0 0; color: #64748b; font-size: 12px; }
        .error-box { margin-bottom: 18px; padding: 12px 14px; border-radius: 8px; background: #fff0ef; color: #a3312b; font-size: 14px; }
        .error-box ul { margin: 0; padding-left: 20px; }
        .success-box { margin-bottom: 18px; padding: 12px 14px; border-radius: 8px; background: #e9f8ef; color: #17683a; font-size: 14px; }
        .button { width: 100%; min-height: 44px; border: 0; border-radius: 8px; background: #1769d2; color: #fff; font: inherit; font-weight: 650; cursor: pointer; }
        .button:hover { background: #1056b1; }
        .switch { margin: 20px 0 0; color: #64748b; font-size: 14px; text-align: center; }
        .switch a { color: #1769d2; font-weight: 650; text-decoration: none; }
        .switch a:hover { text-decoration: underline; }
        footer { padding: 18px 24px; color: #78869a; font-size: 13px; text-align: center; }
        @media (max-width: 480px) { .card { padding: 24px 20px; } }
    </style>
</head>
<body>
    <header class="topbar">
        <a class="brand" href="<?= site_url('/') ?>">PORTAL AKADEMIK · KELAS 1A</a>
    </header>
    <main>
        <section class="card">
            <div class="eyebrow">Portal akademik kelas 1A</div>
            <h1><?= $isRegister ? 'Buat akun' : ($isForgot ? 'Atur ulang kata sandi' : 'Selamat datang kembali') ?></h1>
            <p class="subtitle"><?= $isRegister ? 'Daftar untuk mulai mengelola data mahasiswa.' : ($isForgot ? 'Masukkan email dan kata sandi baru.' : 'Masuk untuk membuka data mahasiswa.') ?></p>

            <?php if ($error): ?>
                <div class="error-box" role="alert"><?= esc($error) ?></div>
            <?php endif ?>
            <?php if ($success = session()->getFlashdata('success')): ?>
                <div class="success-box" role="status"><?= esc($success) ?></div>
            <?php endif ?>
            <?php if ($errors !== []): ?>
                <div class="error-box" role="alert">
                    <ul>
                        <?php foreach ($errors as $message): ?>
                            <li><?= esc($message) ?></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endif ?>

            <form action="<?= site_url($action) ?>" method="post">
                <?= csrf_field() ?>
                <?php if ($isRegister): ?>
                    <div class="field">
                        <label for="name">Nama</label>
                        <input id="name" name="name" type="text" maxlength="100" autocomplete="name" value="<?= esc(session()->getFlashdata('oldName') ?? '') ?>" required>
                    </div>
                <?php endif ?>
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" maxlength="254" autocomplete="email" value="<?= esc(session()->getFlashdata('oldEmail') ?? '') ?>" required>
                </div>
                <div class="field">
                    <label for="password">Kata sandi</label>
                    <input id="password" name="password" type="password" minlength="<?= $isRegister || $isForgot ? '8' : '1' ?>" maxlength="72" autocomplete="<?= $isRegister || $isForgot ? 'new-password' : 'current-password' ?>" required>
                    <?php if ($isRegister || $isForgot): ?>
                        <p class="help">Gunakan minimal 8 karakter.</p>
                    <?php endif ?>
                </div>
                <?php if ($isForgot): ?>
                    <div class="field">
                        <label for="password_confirmation">Konfirmasi kata sandi baru</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
                    </div>
                <?php endif ?>
                <button class="button" type="submit"><?= $isRegister ? 'Daftar' : ($isForgot ? 'Perbarui kata sandi' : 'Masuk') ?></button>
            </form>

            <p class="switch">
                <?php if ($isRegister): ?>
                    Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk</a>
                <?php elseif ($isForgot): ?>
                    Sudah ingat kata sandi? <a href="<?= site_url('login') ?>">Masuk</a>
                <?php else: ?>
                    <a href="<?= site_url('forgot-password') ?>">Lupa kata sandi?</a><br>
                    Belum punya akun? <a href="<?= site_url('register') ?>">Daftar</a>
                <?php endif ?>
            </p>
        </section>
    </main>
    <footer>© <?= date('Y') ?> Portal Akademik Kelas 1A</footer>
</body>
</html>
