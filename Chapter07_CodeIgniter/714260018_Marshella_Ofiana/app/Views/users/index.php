<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengguna | SIAKAD</title>
    <style {csp-style-nonce}>
        :root { --ink: #173a35; --muted: #71817c; --paper: #f3f6f2; --white: #fff; --line: #e1e9e3; --green: #237b63; --green-dark: #155947; --lime: #d3e56b; --coral: #d65f4e; }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--paper); color: var(--ink); font-family: "Trebuchet MS", "Segoe UI", sans-serif; font-size: 14px; }
        a, button { -webkit-tap-highlight-color: transparent; }
        .shell { min-height: 100vh; display: grid; grid-template-columns: 248px minmax(0, 1fr); }
        .sidebar { display: flex; flex-direction: column; padding: 28px 18px 20px; background: var(--ink); color: #e9f2ec; }
        .brand { display: flex; align-items: center; gap: 12px; padding: 0 10px 32px; }
        .brand-mark { width: 38px; height: 38px; display: grid; place-items: center; border-radius: 11px 11px 11px 3px; background: var(--lime); color: var(--ink); font: 700 19px Georgia, serif; }
        .brand-name { font: 20px Georgia, serif; }
        .brand-sub { margin-top: 5px; color: #a9beb4; font-size: 10px; text-transform: uppercase; }
        .nav-label { padding: 0 12px 10px; color: #91aaa0; font-size: 10px; font-weight: 700; text-transform: uppercase; }
        .nav-link { min-height: 44px; display: flex; align-items: center; gap: 12px; padding: 0 12px; border-radius: 6px; color: #d8e5de; text-decoration: none; font-size: 13px; }
        .nav-link:hover, .nav-link.active { background: #2b5148; color: #fff; }
        .nav-icon { width: 22px; color: var(--lime); text-align: center; font-size: 17px; }
        .sidebar-foot { margin-top: auto; padding: 18px 12px 4px; border-top: 1px solid #34554d; color: #a9beb4; font-size: 11px; line-height: 1.6; }
        .main { min-width: 0; padding: 28px clamp(18px, 4vw, 58px) 48px; }
        .topline, .top-actions, .account-head, .account-actions { display: flex; align-items: center; justify-content: space-between; gap: 14px; }
        .topline { margin-bottom: 32px; }
        .crumb { color: var(--muted); font-size: 12px; }
        .crumb strong { color: var(--ink); }
        .top-actions { flex-wrap: wrap; justify-content: flex-end; }
        .local-tag { padding: 7px 10px; border-radius: 4px; background: #e3eee6; color: var(--green-dark); font-size: 10px; font-weight: 700; }
        .user-name { color: var(--muted); font-size: 11px; }
        .logout { border: 0; background: transparent; color: var(--green-dark); font: 700 11px "Trebuchet MS", sans-serif; cursor: pointer; }
        h1 { margin: 0; font: 400 36px/1.1 Georgia, serif; }
        .subtitle { margin: 8px 0 22px; color: var(--muted); font-size: 12px; }
        .panel { margin-bottom: 17px; border: 1px solid var(--line); border-radius: 6px; background: var(--white); }
        .panel-title { padding: 16px 19px; border-bottom: 1px solid var(--line); font: 400 18px Georgia, serif; }
        .panel-body { padding: 18px 19px; }
        .create-grid { display: grid; grid-template-columns: 1.2fr 1.3fr 1fr 1fr 150px; align-items: end; gap: 12px; }
        .field { margin-bottom: 0; }
        .field label { display: block; margin-bottom: 6px; color: #53665e; font-size: 10px; font-weight: 700; }
        .field input, .field select { width: 100%; min-width: 0; min-height: 39px; padding: 0 10px; border: 1px solid #d5e0d8; border-radius: 4px; background: #fff; color: var(--ink); font: inherit; font-size: 12px; outline: none; }
        .field input:focus, .field select:focus { border-color: var(--green); box-shadow: 0 0 0 3px rgba(35, 123, 99, .12); }
        .button { min-height: 39px; display: inline-flex; align-items: center; justify-content: center; padding: 0 13px; border: 0; border-radius: 4px; background: var(--green); color: #fff; font: 700 11px "Trebuchet MS", sans-serif; text-decoration: none; cursor: pointer; }
        .button:hover { background: var(--green-dark); }
        .button.danger { min-height: 31px; background: transparent; color: var(--coral); }
        .button.danger:hover { background: #fbefec; }
        .notice { margin: 0 0 15px; padding: 11px 14px; border-left: 3px solid var(--green); background: #e7f3eb; color: var(--green-dark); font-size: 11px; }
        .notice.error { border-color: var(--coral); background: #fbefec; color: #8c3d32; }
        .errors { margin: 0 0 14px; padding-left: 20px; color: #8c3d32; font-size: 11px; line-height: 1.6; }
        .account-head { padding: 13px 18px; border-bottom: 1px solid var(--line); color: var(--muted); font-size: 10px; text-transform: uppercase; }
        .account-row { display: grid; grid-template-columns: 1.2fr 1.3fr .7fr minmax(190px, .7fr); align-items: center; gap: 12px; padding: 13px 18px; border-bottom: 1px solid #edf1ed; }
        .account-row:last-child { border-bottom: 0; }
        .account-primary { min-width: 0; font-size: 12px; font-weight: 700; overflow-wrap: anywhere; }
        .account-secondary { min-width: 0; color: var(--muted); font-size: 11px; overflow-wrap: anywhere; }
        .role { width: max-content; padding: 5px 8px; border-radius: 3px; background: #edf4e2; color: var(--green-dark); font-size: 10px; font-weight: 700; }
        .account-actions { justify-content: flex-end; }
        details { position: relative; }
        summary { color: var(--green-dark); font-size: 11px; font-weight: 700; cursor: pointer; }
        .edit-form { position: absolute; z-index: 2; top: 28px; right: 0; width: min(320px, 80vw); padding: 14px; border: 1px solid var(--line); border-radius: 5px; background: #fff; box-shadow: 0 12px 32px rgba(20, 52, 45, .15); }
        .edit-form .field { margin-bottom: 10px; }
        .empty { padding: 24px 18px; color: var(--muted); font-size: 12px; }
        @media (max-width: 900px) { .shell { grid-template-columns: 72px minmax(0, 1fr); } .sidebar { align-items: center; padding-inline: 10px; } .brand { padding-inline: 0; } .brand-copy, .nav-label, .nav-text, .sidebar-foot { display: none; } .nav-link { justify-content: center; width: 48px; padding: 0; } .create-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 620px) { .shell { display: block; } .sidebar { position: sticky; z-index: 3; top: 0; height: 58px; flex-direction: row; justify-content: space-between; padding: 9px 14px; } .brand { padding: 0; } .brand-mark { width: 36px; height: 36px; } .brand-copy { display: block; } .brand-name { font-size: 17px; } .nav-text { display: inline; font-size: 11px; } .nav-link { width: auto; min-height: 38px; padding: 0 9px; } .main { padding: 20px 14px 30px; } .topline { align-items: flex-start; } .top-actions { gap: 8px; } .local-tag { display: none; } .user-name { max-width: 90px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; } h1 { font-size: 30px; } .panel-body { padding: 15px; } .create-grid { grid-template-columns: 1fr; } .account-head { display: none; } .account-row { grid-template-columns: minmax(0, 1fr) auto; gap: 6px 12px; padding: 14px; } .account-row .account-primary, .account-row .account-secondary, .account-row .role { grid-column: 1; } .account-actions { grid-column: 2; grid-row: 1 / span 3; flex-direction: column; align-items: flex-end; } }
    </style>
</head>
<body>
<?php $authUser = session()->get('auth_user'); ?>
<div class="shell">
    <aside class="sidebar">
        <div class="brand"><div class="brand-mark">S</div><div class="brand-copy"><div class="brand-name">SIAKAD</div><div class="brand-sub">Akademik kampus</div></div></div>
        <div class="nav-label">Akademik</div>
        <a class="nav-link" href="<?= esc(site_url('dashboard'), 'attr') ?>"><span class="nav-icon" aria-hidden="true">⌂</span><span class="nav-text">Beranda</span></a>
        <a class="nav-link" href="<?= esc(site_url('mahasiswa'), 'attr') ?>"><span class="nav-icon" aria-hidden="true">▤</span><span class="nav-text">Data mahasiswa</span></a>
        <div class="nav-label" style="margin-top: 20px">Administrasi</div>
        <a class="nav-link active" href="<?= esc(site_url('users'), 'attr') ?>" aria-current="page"><span class="nav-icon" aria-hidden="true">♙</span><span class="nav-text">Pengguna</span></a>
        <div class="sidebar-foot">Sistem informasi akademik<br>Database lokal · siakad</div>
    </aside>
    <main class="main">
        <div class="topline"><div class="crumb">SIAKAD <span aria-hidden="true">/</span> <strong>Pengguna</strong></div><div class="top-actions"><span class="local-tag">DATABASE LOKAL</span><span class="user-name"><?= esc($authUser['name'] ?? '') ?></span><form method="post" action="<?= esc(site_url('logout'), 'attr') ?>"><?= csrf_field() ?><button class="logout" type="submit">Keluar</button></form></div></div>
        <h1>Pengguna</h1>
        <p class="subtitle">Kelola akses admin dan staf SIAKAD.</p>
        <?php if ($message): ?><div class="notice" role="status"><?= esc($message) ?></div><?php endif ?>
        <?php if ($error): ?><div class="notice error" role="alert"><?= esc($error) ?></div><?php endif ?>
        <?php if ($errors !== []): ?><ul class="errors" role="alert"><?php foreach ($errors as $message): ?><li><?= esc($message) ?></li><?php endforeach ?></ul><?php endif ?>
        <section class="panel" aria-labelledby="add-heading">
            <div class="panel-title" id="add-heading">Tambah akun</div>
            <div class="panel-body">
                <form method="post" action="<?= esc(site_url('users/save'), 'attr') ?>" class="create-grid">
                    <?= csrf_field() ?>
                    <div class="field"><label for="new-name">Nama</label><input id="new-name" name="name" maxlength="100" value="<?= esc(old('name'), 'attr') ?>" required></div>
                    <div class="field"><label for="new-email">Email</label><input id="new-email" name="email" type="email" maxlength="190" value="<?= esc(old('email'), 'attr') ?>" required></div>
                    <div class="field"><label for="new-password">Kata sandi</label><input id="new-password" name="password" type="password" minlength="10" maxlength="72" autocomplete="new-password" required></div>
                    <div class="field"><label for="new-role">Peran</label><select id="new-role" name="role"><option value="staff">Staf</option><option value="admin">Admin</option></select></div>
                    <button class="button" type="submit">Buat akun</button>
                </form>
            </div>
        </section>
        <section class="panel" aria-labelledby="accounts-heading">
            <div class="panel-title" id="accounts-heading">Daftar akun</div>
            <div class="account-head"><span>Nama</span><span>Email</span><span>Peran</span><span>Aksi</span></div>
            <?php if ($users === []): ?>
                <div class="empty">Belum ada akun pengguna.</div>
            <?php else: ?>
                <?php foreach ($users as $user): ?>
                    <article class="account-row">
                        <div class="account-primary"><?= esc($user['name']) ?></div>
                        <div class="account-secondary"><?= esc($user['email']) ?></div>
                        <div class="role"><?= $user['role'] === 'admin' ? 'Admin' : 'Staf' ?></div>
                        <div class="account-actions">
                            <details>
                                <summary>Edit</summary>
                                <form class="edit-form" method="post" action="<?= esc(site_url('users/save'), 'attr') ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int) $user['id'] ?>">
                                    <div class="field"><label>Nama</label><input name="name" value="<?= esc($user['name'], 'attr') ?>" maxlength="100" required></div>
                                    <div class="field"><label>Email</label><input name="email" type="email" value="<?= esc($user['email'], 'attr') ?>" maxlength="190" required></div>
                                    <div class="field"><label>Peran</label><select name="role"><option value="staff" <?= $user['role'] === 'staff' ? 'selected' : '' ?>>Staf</option><option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Admin</option></select></div>
                                    <div class="field"><label>Kata sandi baru (opsional)</label><input name="password" type="password" minlength="10" maxlength="72" autocomplete="new-password"></div>
                                    <button class="button" type="submit">Simpan perubahan</button>
                                </form>
                            </details>
                            <form method="post" action="<?= esc(site_url('users/delete'), 'attr') ?>" onsubmit="return confirm('Hapus akun <?= esc($user['name'], 'js') ?>?')">
                                <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $user['id'] ?>">
                                <button class="button danger" type="submit">Hapus</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach ?>
            <?php endif ?>
        </section>
    </main>
</div>
</body>
</html>