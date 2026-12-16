<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar | Nusantara</title>
    <style>
        :root { --navy:#08253f; --teal:#18a7a0; --cream:#fffaf3; --line:#dce8ed; --muted:#60758a; --danger:#b42318; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; display:grid; place-items:center; background:linear-gradient(135deg,#08253f 0%,#0b4c64 100%); font-family:Inter,"Segoe UI",Arial,sans-serif; color:var(--navy); }
        .auth-shell { width:min(920px,calc(100% - 32px)); min-height:560px; display:grid; grid-template-columns:.9fr 1.1fr; overflow:hidden; border-radius:18px; background:#fff; box-shadow:0 28px 80px rgba(0,0,0,.28); }
        .auth-brand { display:flex; flex-direction:column; justify-content:space-between; padding:42px; color:#fff; background:linear-gradient(155deg,rgba(24,167,160,.92),rgba(8,37,63,.96)); }
        .brand { color:#fff; text-decoration:none; font-size:1.2rem; font-weight:800; }
        .brand-mark { display:inline-grid; width:42px; height:42px; margin-right:8px; place-items:center; border:1px solid rgba(255,255,255,.45); border-radius:50%; }
        .auth-brand h1 { margin:0; max-width:320px; font-family:Georgia,"Times New Roman",serif; font-size:3.2rem; line-height:1; letter-spacing:-.04em; }
        .auth-brand p { max-width:310px; margin:18px 0 0; color:rgba(255,255,255,.78); line-height:1.7; }
        .auth-form { display:flex; flex-direction:column; justify-content:center; padding:36px 64px; }
        .auth-form h2 { margin:0 0 8px; font-size:2rem; }
        .subtitle { margin:0 0 22px; color:var(--muted); }
        .field { display:grid; gap:7px; margin-bottom:12px; }
        label { font-size:.88rem; font-weight:800; }
        input { width:100%; height:46px; border:1px solid var(--line); border-radius:8px; padding:0 14px; font:inherit; outline:none; }
        input:focus { border-color:var(--teal); box-shadow:0 0 0 3px rgba(24,167,160,.12); }
        .button { width:100%; height:50px; border:0; border-radius:8px; background:var(--teal); color:#fff; font:inherit; font-weight:800; cursor:pointer; }
        .button:hover { background:#13978f; }
        .switch { margin:16px 0 0; text-align:center; color:var(--muted); }
        .switch a { color:var(--teal); font-weight:800; text-decoration:none; }
        .alert { margin-bottom:14px; border-radius:8px; padding:10px 12px; font-size:.9rem; }
        .alert-error { background:#fee4e2; color:var(--danger); }
        @media(max-width:720px) { body { align-items:start; padding:16px 0; } .auth-shell { grid-template-columns:1fr; } .auth-brand { min-height:220px; padding:28px; } .auth-brand h1 { font-size:2.4rem; } .auth-form { padding:32px 28px; } }
    </style>
</head>
<body>
<main class="auth-shell">
    <section class="auth-brand">
        <a class="brand" href="<?= base_url('/') ?>"><span class="brand-mark">⚓</span>NUSANTARA</a>
        <div>
            <h1>Bergabung dengan tim operasional.</h1>
            <p>Buat akun untuk mulai mengelola informasi armada kapal.</p>
        </div>
    </section>
    <section class="auth-form">
        <h2>Buat akun baru</h2>
        <p class="subtitle">Lengkapi data berikut untuk mendaftar.</p>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif ?>
        <?php $errors = session()->getFlashdata('errors'); ?>
        <?php if ($errors): ?>
            <div class="alert alert-error"><?= esc(implode(' ', $errors)) ?></div>
        <?php endif ?>
        <form action="<?= base_url('signup') ?>" method="post">
            <?= csrf_field() ?>
            <div class="field">
                <label for="name">Nama lengkap</label>
                <input id="name" name="name" value="<?= esc(old('name')) ?>" placeholder="Nama Anda" required>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="<?= esc(old('email')) ?>" placeholder="nama@email.com" required>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" placeholder="Minimal 8 karakter" required>
            </div>
            <div class="field">
                <label for="password_confirm">Konfirmasi password</label>
                <input id="password_confirm" name="password_confirm" type="password" placeholder="Ulangi password" required>
            </div>
            <button class="button" type="submit">Daftar</button>
        </form>
        <p class="switch">Sudah punya akun? <a href="<?= base_url('login') ?>">Masuk di sini</a></p>
    </section>
</main>
</body>
</html>
