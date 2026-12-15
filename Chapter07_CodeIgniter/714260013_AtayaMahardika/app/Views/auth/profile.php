<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil | Nusantara</title>
    <style>
        :root { --navy:#08253f; --teal:#18a7a0; --line:#dce8ed; --muted:#60758a; --danger:#b42318; }
        * { box-sizing:border-box; }
        body { margin:0; min-height:100vh; background:#f3f8fa; color:var(--navy); font-family:Inter,"Segoe UI",Arial,sans-serif; }
        .container { width:min(760px,calc(100% - 32px)); margin:0 auto; padding:38px 0; }
        .topbar { display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; }
        .brand { color:var(--navy); text-decoration:none; font-weight:800; letter-spacing:.03em; }
        .links { display:flex; gap:10px; }
        .button-link { display:inline-flex; align-items:center; justify-content:center; min-height:40px; padding:0 14px; border-radius:8px; background:#e5eef2; color:var(--navy); text-decoration:none; font-weight:700; }
        h1 { margin:0 0 20px; font-size:2rem; }
        .card { margin-bottom:18px; padding:26px; border:1px solid var(--line); border-radius:14px; background:#fff; box-shadow:0 10px 30px rgba(8,37,63,.05); }
        .card h2 { margin:0 0 18px; font-size:1.15rem; }
        .info { display:grid; grid-template-columns:150px 1fr; gap:14px; margin:0; }
        .info dt { color:var(--muted); font-weight:700; }
        .info dd { margin:0; overflow-wrap:anywhere; }
        .notice { margin:16px 0 0; color:var(--muted); font-size:.9rem; line-height:1.55; }
        .field { margin-bottom:16px; }
        label { display:block; margin-bottom:7px; font-size:.9rem; font-weight:800; }
        .password-wrap { position:relative; }
        input { width:100%; height:46px; border:1px solid var(--line); border-radius:8px; padding:0 50px 0 13px; font:inherit; }
        input:focus { border-color:var(--teal); outline:3px solid rgba(24,167,160,.12); }
        .toggle-password { position:absolute; top:4px; right:5px; width:38px; height:38px; display:grid; place-items:center; border:0; border-radius:7px; background:transparent; color:var(--muted); cursor:pointer; }
        .toggle-password:hover { background:#eef7f8; color:var(--teal); }
        .toggle-password svg { width:20px; height:20px; fill:none; stroke:currentColor; stroke-width:1.8; stroke-linecap:round; stroke-linejoin:round; }
        .button { min-height:44px; padding:0 17px; border:0; border-radius:8px; background:var(--teal); color:#fff; font:inherit; font-weight:800; cursor:pointer; }
        .button:hover { background:#13978f; }
        .button-danger { background:#dc2626; }
        .button-danger:hover { background:#b91c1c; }
        .alert { margin-bottom:16px; border-radius:8px; padding:12px 15px; }
        .alert-success { background:#dcfce7; color:#166534; }
        .alert-error { background:#fee4e2; color:var(--danger); }
        .logout-form { display:flex; justify-content:flex-end; }
        @media(max-width:520px) { .container { padding:24px 0; } .card { padding:20px; } .info { grid-template-columns:1fr; gap:6px; } .info dd { margin-bottom:10px; } .topbar { align-items:flex-start; gap:12px; } .links { flex-direction:column; } }
    </style>
</head>
<body>
<main class="container">
    <header class="topbar">
        <a class="brand" href="<?= base_url('/') ?>">⚓ NUSANTARA</a>
        <div class="links">
            <a class="button-link" href="<?= base_url('kapal') ?>">Dashboard</a>
            <a class="button-link" href="<?= base_url('/') ?>">Beranda</a>
        </div>
    </header>

    <h1>Profil Akun</h1>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif ?>
    <?php $errors = session()->getFlashdata('errors'); ?>
    <?php if ($errors): ?>
        <div class="alert alert-error"><?= esc(implode(' ', $errors)) ?></div>
    <?php endif ?>

    <section class="card" aria-labelledby="account-details">
        <h2 id="account-details">Data akun</h2>
        <dl class="info">
            <dt>Nama</dt>
            <dd><?= esc($name) ?></dd>
            <dt>Email</dt>
            <dd><?= esc($email) ?></dd>
            <dt>Peran</dt>
            <dd><?= esc($role === 'admin' ? 'Administrator' : 'Pengguna') ?></dd>
            <dt>Password</dt>
            <dd>Tersimpan aman dan tidak dapat ditampilkan.</dd>
        </dl>
        <p class="notice">Password disimpan dalam bentuk hash. Untuk menggantinya, masukkan password saat ini dan password baru di bawah.</p>
    </section>

    <section class="card" aria-labelledby="change-password">
        <h2 id="change-password">Ubah password</h2>
        <form action="<?= base_url('profil/password') ?>" method="post">
            <?= csrf_field() ?>
            <div class="field">
                <label for="current_password">Password saat ini</label>
                <div class="password-wrap">
                    <input id="current_password" name="current_password" type="password" autocomplete="current-password" required>
                    <button class="toggle-password" type="button" aria-label="Tampilkan password saat ini" aria-pressed="false" data-password-target="current_password">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>
            <div class="field">
                <label for="password">Password baru</label>
                <div class="password-wrap">
                    <input id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>
                    <button class="toggle-password" type="button" aria-label="Tampilkan password baru" aria-pressed="false" data-password-target="password">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>
            <div class="field">
                <label for="password_confirm">Konfirmasi password baru</label>
                <div class="password-wrap">
                    <input id="password_confirm" name="password_confirm" type="password" minlength="8" autocomplete="new-password" required>
                    <button class="toggle-password" type="button" aria-label="Tampilkan konfirmasi password" aria-pressed="false" data-password-target="password_confirm">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
            </div>
            <button class="button" type="submit">Simpan password baru</button>
        </form>
    </section>

    <form class="logout-form" action="<?= base_url('profil/logout') ?>" method="post">
        <?= csrf_field() ?>
        <button class="button button-danger" type="submit">Keluar dari akun</button>
    </form>
</main>
<script>
    document.querySelectorAll('.toggle-password').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.passwordTarget);
            const isVisible = input.type === 'text';

            input.type = isVisible ? 'password' : 'text';
            button.setAttribute('aria-pressed', String(!isVisible));
            button.setAttribute('aria-label', `${isVisible ? 'Tampilkan' : 'Sembunyikan'} ${input.labels[0].textContent.toLowerCase()}`);
        });
    });
</script>
</body>
</html>
