<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - SIAKAD</title>
    <style>
        :root {
            --navy: #13263d;
            --blue: #174a8b;
            --orange: #c75f00;
            --ink: #17263d;
            --muted: #5e6f84;
            --line: #dce4ee;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background: linear-gradient(135deg, #fff 0%, #f7f9fc 100%);
        }
        .page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(300px, 1fr) minmax(420px, 520px);
        }
        .intro {
            min-height: 100vh;
            padding: 48px clamp(32px, 7vw, 96px);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: var(--navy);
            color: #fff;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            text-decoration: none;
            font-size: 18px;
            font-weight: 750;
        }
        .brand-mark {
            width: 42px;
            height: 42px;
            border-radius: 11px;
            display: grid;
            place-items: center;
            color: var(--navy);
            background: #ffad42;
        }
        .intro-copy { max-width: 520px; }
        .intro-copy h1 { margin: 0 0 18px; font-size: clamp(38px, 5vw, 58px); line-height: 1.06; letter-spacing: -.04em; }
        .intro-copy p { margin: 0; color: #d8e6ed; font-size: 17px; line-height: 1.7; }
        .intro-footer { color: #91a9b9; font-size: 12px; }
        .form-side { display: grid; place-items: center; padding: 40px; background: #fff; }
        .form-card { width: 100%; max-width: 390px; }
        h2 { margin: 0 0 8px; color: var(--navy); font-size: 27px; }
        .subtitle { margin: 0 0 26px; color: var(--muted); font-size: 14px; }
        .alert { margin: 0 0 18px; padding: 11px 13px; border-radius: 8px; font-size: 13px; }
        .alert-error { background: #fff0f0; color: #9d2d2d; border: 1px solid #ffd4d4; }
        .alert ul { margin: 5px 0 0; padding-left: 18px; }
        .field { margin-bottom: 17px; }
        label { display: block; margin-bottom: 8px; color: #34485a; font-size: 13px; font-weight: 700; }
        input {
            width: 100%;
            height: 48px;
            border: 1px solid #ccd8df;
            border-radius: 8px;
            background: #fff;
            padding: 0 14px;
            color: var(--ink);
            font: inherit;
        }
        input:focus { outline: none; border-color: var(--blue); box-shadow: 0 0 0 3px rgba(23, 74, 139, .12); }
        .submit {
            width: 100%;
            height: 48px;
            border: 0;
            border-radius: 8px;
            background: var(--orange);
            color: #fff;
            font: 700 14px "Segoe UI", Arial, sans-serif;
            cursor: pointer;
        }
        .submit:hover { background: #a64f00; }
        .link { display: block; margin-top: 18px; text-align: center; color: var(--blue); font-size: 13px; font-weight: 650; text-decoration: none; }
        @media (max-width: 760px) {
            .page { grid-template-columns: 1fr; }
            .intro { min-height: 190px; padding: 24px; }
            .intro-copy { margin: 24px 0; }
            .intro-copy h1 { font-size: 32px; }
            .intro-copy p, .intro-footer { display: none; }
            .form-side { min-height: calc(100vh - 190px); padding: 36px 24px; }
        }
    </style>
</head>
<body>
<main class="page">
    <section class="intro">
        <a class="brand" href="<?= site_url('/') ?>"><span class="brand-mark">S</span><span>SIAKAD</span></a>
        <div class="intro-copy">
            <h1>Buat akun SIAKAD</h1>
            <p>Daftarkan akun untuk masuk dan mengelola informasi akademik.</p>
        </div>
        <div class="intro-footer">SIAKAD · Sistem Informasi Akademik</div>
    </section>
    <section class="form-side">
        <div class="form-card">
            <h2>Daftar akun</h2>
            <p class="subtitle">Username minimal 3 karakter. Password minimal 8 karakter.</p>
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-error">
                    <strong>Periksa kembali data berikut:</strong>
                    <ul><?php foreach (session()->getFlashdata('errors') as $error): ?><li><?= esc($error) ?></li><?php endforeach ?></ul>
                </div>
            <?php endif ?>
            <form action="<?= site_url('register') ?>" method="post">
                <?= csrf_field() ?>
                <div class="field">
                    <label for="username">Username</label>
                    <input id="username" name="username" type="text" value="<?= esc(old('username')) ?>" minlength="3" maxlength="50" autocomplete="username" required autofocus>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
                </div>
                <div class="field">
                    <label for="password_confirm">Konfirmasi password</label>
                    <input id="password_confirm" name="password_confirm" type="password" minlength="8" maxlength="72" autocomplete="new-password" required>
                </div>
                <button class="submit" type="submit">Daftar</button>
            </form>
            <a class="link" href="<?= site_url('login') ?>">Sudah punya akun? Masuk</a>
        </div>
    </section>
</main>
</body>
</html>
