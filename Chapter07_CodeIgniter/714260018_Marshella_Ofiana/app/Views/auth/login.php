<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | SIAKAD Portal Akademik</title>
    <style {csp-style-nonce}>
        :root { --ink: #173a35; --muted: #71817c; --paper: #f3f6f2; --line: #e1e9e3; --green: #237b63; --lime: #d3e56b; --coral: #d65f4e; }
        * { box-sizing: border-box; }
        body { min-height: 100vh; display: grid; place-items: center; margin: 0; padding: 24px; background: var(--paper); color: var(--ink); font-family: "Trebuchet MS", "Segoe UI", sans-serif; }
        .login-shell { width: min(940px, 100%); min-height: 540px; display: grid; grid-template-columns: 1fr 1fr; overflow: hidden; background: #fff; border: 1px solid var(--line); border-radius: 8px; box-shadow: 0 24px 70px rgba(20, 52, 45, .12); }
        .brand-panel { position: relative; display: flex; flex-direction: column; justify-content: space-between; overflow: hidden; padding: 38px; background: var(--ink); color: #fff; }
        .brand-panel::after { content: "S"; position: absolute; right: -18px; bottom: -123px; color: rgba(211, 229, 107, .11); font: 300 380px/1 Georgia, serif; pointer-events: none; }
        .brand { position: relative; z-index: 1; display: flex; align-items: center; gap: 12px; }
        .brand-mark { width: 40px; height: 40px; display: grid; place-items: center; border-radius: 11px 11px 11px 3px; background: var(--lime); color: var(--ink); font: 700 20px Georgia, serif; }
        .brand-name { font: 22px Georgia, serif; }
        .brand-caption { color: #a9beb4; font-size: 10px; text-transform: uppercase; }
        .panel-copy { position: relative; z-index: 1; max-width: 360px; margin: auto 0; }
        .eyebrow { color: var(--lime); font-size: 10px; font-weight: 700; text-transform: uppercase; }
        h1 { margin: 12px 0; font: 400 39px/1.1 Georgia, serif; }
        .panel-copy p { color: #c4d4cb; font-size: 13px; line-height: 1.7; }
        .panel-foot { position: relative; z-index: 1; color: #a9beb4; font-size: 11px; }
        .form-panel { display: flex; align-items: center; padding: 56px clamp(28px, 6vw, 66px); }
        .form-content { width: 100%; max-width: 360px; margin: auto; }
        .form-content h2 { margin: 0; font: 400 28px Georgia, serif; }
        .form-intro { margin: 8px 0 27px; color: var(--muted); font-size: 12px; line-height: 1.6; }
        .back-link { display: inline-flex; align-items: center; gap: 7px; margin-bottom: 22px; color: var(--green); font-size: 11px; font-weight: 700; text-decoration: none; }
        .back-link:hover { text-decoration: underline; }
        .field { margin-bottom: 17px; }
        label { display: block; margin-bottom: 7px; color: #435b51; font-size: 11px; font-weight: 700; }
        input { width: 100%; min-height: 44px; padding: 0 12px; border: 1px solid #d5e0d8; border-radius: 4px; background: #fff; color: var(--ink); font: inherit; outline: none; }
        input:focus { border-color: var(--green); box-shadow: 0 0 0 3px rgba(35, 123, 99, .12); }
        .password-field { position: relative; }
        .password-field input { padding-right: 88px; }
        .password-toggle { position: absolute; top: 50%; right: 10px; padding: 6px; transform: translateY(-50%); border: 0; background: transparent; color: var(--green); font: 700 10px "Trebuchet MS", sans-serif; cursor: pointer; }
        .password-toggle:focus-visible { border-radius: 3px; outline: 2px solid var(--green); outline-offset: 2px; }
        .submit { width: 100%; min-height: 45px; margin-top: 7px; border: 0; border-radius: 4px; background: var(--green); color: #fff; font: 700 12px "Trebuchet MS", sans-serif; cursor: pointer; }
        .submit:hover { background: #155947; }
        .notice { margin-bottom: 17px; padding: 11px 13px; border-left: 3px solid var(--coral); background: #fbefec; color: #8c3d32; font-size: 12px; line-height: 1.5; }
        @media (max-width: 640px) {
            body { padding: 0; }
            .login-shell { min-height: 100vh; grid-template-columns: 1fr; border: 0; border-radius: 0; }
            .brand-panel { min-height: 210px; padding: 24px; }
            .brand-panel::after { right: 3px; bottom: -69px; font-size: 210px; }
            .panel-copy { margin: 26px 0 0; }
            .panel-copy h1 { font-size: 29px; }
            .panel-copy p, .panel-foot { display: none; }
            .form-panel { align-items: flex-start; padding: 34px 24px 44px; }
        }
    </style>
</head>
<body>
<main class="login-shell">
    <section class="brand-panel" aria-label="SIAKAD">
        <div class="brand"><div class="brand-mark">S</div><div><div class="brand-name">SIAKAD</div><div class="brand-caption">Akademik kampus</div></div></div>
        <div class="panel-copy"><div class="eyebrow">Sistem informasi akademik</div><h1>Ruang kerja akademik Anda.</h1><p>Satu pintu untuk melihat data mahasiswa dan mengelola layanan akademik kampus.</p></div>
        <div class="panel-foot">Database lokal · siakad</div>
    </section>
    <section class="form-panel">
        <div class="form-content">
            <a class="back-link" href="<?= esc(site_url(), 'attr') ?>"><span aria-hidden="true">←</span> Kembali ke halaman utama</a>
            <h2>Masuk akun</h2>
            <p class="form-intro">Gunakan email dan kata sandi akun SIAKAD Anda.</p>
            <?php if ($error): ?><div class="notice" role="alert"><?= esc($error) ?></div><?php endif ?>
            <form method="post" action="<?= esc(site_url('login'), 'attr') ?>">
                <?= csrf_field() ?>
                <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="<?= esc(old('email'), 'attr') ?>" autocomplete="username" required autofocus></div>
                <div class="field">
                    <label for="password">Kata sandi</label>
                    <div class="password-field">
                        <input id="password" name="password" type="password" autocomplete="current-password" required>
                        <button class="password-toggle" type="button" aria-controls="password" aria-pressed="false">Tampilkan</button>
                    </div>
                </div>
                <button class="submit" type="submit">Masuk ke SIAKAD</button>
            </form>
        </div>
    </section>
</main>
<script {csp-script-nonce}>
    const passwordInput = document.getElementById('password');
    const passwordToggle = document.querySelector('.password-toggle');

    passwordToggle.addEventListener('click', () => {
        const isVisible = passwordInput.type === 'text';
        passwordInput.type = isVisible ? 'password' : 'text';
        passwordToggle.textContent = isVisible ? 'Tampilkan' : 'Sembunyikan';
        passwordToggle.setAttribute('aria-pressed', String(!isVisible));
    });
</script>
</body>
</html>