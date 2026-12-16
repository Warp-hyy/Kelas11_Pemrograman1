<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - SIAKAD</title>
    <style>
        :root {
            --navy: #13263d;
            --blue: #174a8b;
            --cyan: #ffad42;
            --orange: #c75f00;
            --ink: #17263d;
            --muted: #5e6f84;
            --line: #cbd9ec;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 10% 10%, rgba(255, 173, 66, .12), transparent 24rem),
                linear-gradient(135deg, #fff 0%, #f7f9fc 100%);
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
            overflow: hidden;
            position: relative;
        }
        .intro::after {
            content: "";
            position: absolute;
            width: 380px;
            height: 380px;
            right: -210px;
            bottom: -210px;
            border: 70px solid rgba(132, 211, 220, .08);
            border-radius: 50%;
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
            background: var(--cyan);
        }
        .intro-copy { max-width: 520px; position: relative; z-index: 1; }
        .intro-copy h1 {
            margin: 0 0 18px;
            font-size: clamp(38px, 5vw, 58px);
            line-height: 1.06;
            letter-spacing: -.04em;
        }
        .intro-copy p {
            max-width: 480px;
            margin: 0;
            color: #c7d5df;
            font-size: 17px;
            line-height: 1.7;
        }
        .intro-footer { color: #91a9b9; font-size: 12px; position: relative; z-index: 1; }
        .login-side {
            display: grid;
            place-items: center;
            padding: 40px;
            background: #fff;
        }
        .login-card { width: 100%; max-width: 390px; }
        .login-card h2 { margin: 0 0 8px; color: var(--navy); font-size: 27px; }
        .login-card .subtitle { margin: 0 0 28px; color: var(--muted); font-size: 14px; }
        .alert {
            margin: 0 0 18px;
            padding: 11px 13px;
            border-radius: 8px;
            font-size: 13px;
        }
        .alert-error { background: #fff0f0; color: #9d2d2d; border: 1px solid #ffd4d4; }
        .alert-success { background: #edf8f1; color: #286840; border: 1px solid #cfe8d7; }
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
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }
        input:focus { border-color: var(--blue); box-shadow: 0 0 0 3px rgba(23, 74, 139, .12); }
        .password-row { position: relative; }
        .password-row input { padding-right: 82px; }
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: transparent;
            color: var(--orange);
            cursor: pointer;
            font: 700 12px "Segoe UI", Arial, sans-serif;
        }
        .login-button {
            width: 100%;
            height: 48px;
            border: 0;
            border-radius: 8px;
            background: var(--orange);
            color: #fff;
            font: 700 14px "Segoe UI", Arial, sans-serif;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(199, 95, 0, .2);
        }
        .login-button:hover { background: #a64f00; }
        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: var(--blue);
            font-size: 13px;
            text-decoration: none;
            font-weight: 650;
        }
        .register-link { margin-top: 12px; }
        @media (max-width: 760px) {
            .page { grid-template-columns: 1fr; }
            .intro { min-height: 210px; padding: 24px; }
            .intro-copy { margin: 28px 0; }
            .intro-copy h1 { font-size: 34px; }
            .intro-copy p, .intro-footer { display: none; }
            .login-side { min-height: calc(100vh - 210px); padding: 36px 24px; }
        }
    </style>
</head>
<body>
<main class="page">
    <section class="intro">
        <a class="brand" href="<?= site_url('/') ?>">
            <span class="brand-mark">S</span>
            <span>SIAKAD</span>
        </a>
        <div class="intro-copy">
            <h1>Sistem Informasi Akademik</h1>
            <p>Kelola data mahasiswa dan informasi akademik dalam satu dashboard yang terhubung langsung ke database.</p>
        </div>
        <div class="intro-footer">SIAKAD · Sistem Informasi Akademik</div>
    </section>

    <section class="login-side">
        <div class="login-card">
            <h2>Masuk ke akun</h2>
            <p class="subtitle">Masukkan username dan password akun Anda.</p>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
            <?php endif ?>
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
            <?php endif ?>

            <form action="<?= site_url('login') ?>" method="post">
                <?= csrf_field() ?>
                <div class="field">
                    <label for="username">Username</label>
                    <input id="username" name="username" type="text" value="<?= esc(old('username')) ?>" autocomplete="username" required autofocus>
                </div>
                <div class="field">
                    <label for="password">Password</label>
                    <div class="password-row">
                        <input id="password" name="password" type="password" autocomplete="current-password" required>
                        <button class="toggle-password" type="button" id="togglePassword" aria-label="Tampilkan password">Tampilkan</button>
                    </div>
                </div>
                <button class="login-button" type="submit">Masuk</button>
            </form>
            <a class="back-link register-link" href="<?= site_url('register') ?>">Belum punya akun? Daftar</a>
            <a class="back-link" href="<?= site_url('/') ?>">← Kembali ke halaman utama</a>
        </div>
    </section>
</main>
<script>
    const password = document.getElementById('password');
    const toggle = document.getElementById('togglePassword');
    toggle.addEventListener('click', function () {
        const visible = password.type === 'text';
        password.type = visible ? 'password' : 'text';
        toggle.textContent = visible ? 'Tampilkan' : 'Sembunyikan';
        toggle.setAttribute('aria-label', visible ? 'Tampilkan password' : 'Sembunyikan password');
    });
</script>
</body>
</html>
