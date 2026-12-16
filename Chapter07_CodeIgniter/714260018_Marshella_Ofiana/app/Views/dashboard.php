<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | SIAKAD</title>
    <style {csp-style-nonce}>
        :root {
            --ink: #173a35;
            --muted: #71817c;
            --paper: #f3f6f2;
            --white: #fff;
            --line: #e1e9e3;
            --green: #237b63;
            --green-dark: #155947;
            --lime: #d3e56b;
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--paper); color: var(--ink); font-family: "Trebuchet MS", "Segoe UI", sans-serif; font-size: 14px; -webkit-font-smoothing: antialiased; }
        a { -webkit-tap-highlight-color: transparent; }
        .shell { min-height: 100vh; display: grid; grid-template-columns: 248px minmax(0, 1fr); }
        .sidebar { background: var(--ink); color: #e9f2ec; display: flex; flex-direction: column; padding: 28px 18px 20px; }
        .brand { display: flex; align-items: center; gap: 12px; padding: 0 10px 32px; }
        .brand-mark { width: 38px; height: 38px; display: grid; place-items: center; background: var(--lime); color: var(--ink); font-family: Georgia, serif; font-size: 19px; font-weight: 700; border-radius: 11px 11px 11px 3px; }
        .brand-name { font-family: Georgia, serif; font-size: 20px; line-height: 1; }
        .brand-sub { margin-top: 5px; color: #a9beb4; font-size: 10px; text-transform: uppercase; }
        .nav-label { padding: 0 12px 10px; color: #91aaa0; font-size: 10px; font-weight: 700; text-transform: uppercase; }
        .nav-link { min-height: 44px; display: flex; align-items: center; gap: 12px; padding: 0 12px; color: #d8e5de; text-decoration: none; border-radius: 7px; font-size: 13px; }
        .nav-link:hover, .nav-link.active { background: #2b5148; color: #fff; }
        .nav-icon { width: 22px; display: grid; place-items: center; color: var(--lime); font-size: 17px; }
        .sidebar-foot { margin-top: auto; padding: 18px 12px 4px; color: #a9beb4; font-size: 11px; line-height: 1.6; border-top: 1px solid #34554d; }
        .main { min-width: 0; padding: 28px clamp(20px, 4vw, 58px) 48px; }
        .topline { display: flex; justify-content: space-between; align-items: center; gap: 18px; margin-bottom: 27px; }
        .top-actions { display: flex; align-items: center; justify-content: flex-end; flex-wrap: wrap; gap: 12px; }
        .user-name { color: var(--muted); font-size: 11px; }
        .landing-link { color: var(--green-dark); font-size: 11px; font-weight: 700; text-decoration: none; }
        .landing-link:hover { text-decoration: underline; }
        .logout { border: 0; background: transparent; color: var(--green-dark); font: 700 11px "Trebuchet MS", sans-serif; cursor: pointer; }
        .notice.error { margin: 0 0 18px; padding: 11px 13px; border-left: 3px solid #d65f4e; background: #fbefec; color: #8c3d32; font-size: 12px; }
        .crumb { color: var(--muted); font-size: 12px; }
        .crumb strong { color: var(--ink); font-weight: 600; }
        .local-tag { color: var(--green-dark); background: #e3eee6; padding: 7px 10px; border-radius: 4px; font-size: 11px; font-weight: 700; }
        .welcome { position: relative; overflow: hidden; min-height: 208px; display: flex; align-items: center; justify-content: space-between; gap: 30px; padding: 32px clamp(24px, 4vw, 48px); background: var(--ink); color: #fff; border-radius: 7px; }
        .welcome::after { content: "S"; position: absolute; right: 28px; bottom: -82px; color: rgba(211, 229, 107, .1); font: 300 290px/1 Georgia, serif; pointer-events: none; }
        .welcome-copy { position: relative; z-index: 1; max-width: 570px; }
        .eyebrow { margin: 0 0 12px; color: var(--lime); font-size: 10px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; }
        h1 { margin: 0; font: 400 clamp(29px, 3vw, 39px)/1.12 Georgia, serif; }
        .welcome p:not(.eyebrow) { max-width: 490px; margin: 11px 0 0; color: #c4d4cb; font-size: 13px; line-height: 1.65; }
        .welcome-actions { position: relative; z-index: 1; display: flex; flex-wrap: wrap; gap: 9px; }
        .button { min-height: 41px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 0 14px; border: 1px solid transparent; border-radius: 4px; background: var(--lime); color: var(--ink); font-size: 12px; font-weight: 700; text-decoration: none; transition: background .16s ease, transform .16s ease; }
        .button:hover { background: #e2ee98; transform: translateY(-1px); }
        .button.secondary { border-color: #577168; background: transparent; color: #fff; }
        .button.secondary:hover { background: #2b5148; }
        .section-heading { display: flex; align-items: end; justify-content: space-between; gap: 16px; margin: 30px 0 14px; }
        .section-heading h2 { margin: 0; font: 400 22px/1.2 Georgia, serif; }
        .section-heading p { margin: 5px 0 0; color: var(--muted); font-size: 12px; }
        .text-link { color: var(--green-dark); font-size: 12px; font-weight: 700; text-decoration: none; }
        .text-link:hover { text-decoration: underline; }
        .stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); background: var(--white); border: 1px solid var(--line); border-radius: 6px; }
        .stat { min-height: 103px; padding: 19px 21px; border-right: 1px solid var(--line); }
        .stat:last-child { border-right: 0; }
        .stat-label { color: var(--muted); font-size: 11px; }
        .stat-value { margin-top: 11px; font: 400 28px/1 Georgia, serif; }
        .stat-note { margin-left: 7px; color: var(--muted); font: 11px "Trebuchet MS", sans-serif; }
        .content-grid { display: grid; grid-template-columns: minmax(0, 1.45fr) minmax(245px, .75fr); gap: 16px; margin-top: 20px; }
        .panel { min-width: 0; background: var(--white); border: 1px solid var(--line); border-radius: 6px; }
        .panel-head { display: flex; justify-content: space-between; align-items: center; gap: 12px; padding: 17px 19px; border-bottom: 1px solid var(--line); }
        .panel-head h2 { margin: 0; font: 400 18px Georgia, serif; }
        .panel-meta { margin-top: 5px; color: var(--muted); font-size: 11px; }
        .student-list { margin: 0; padding: 0; list-style: none; }
        .student-row { display: grid; grid-template-columns: minmax(95px, .8fr) minmax(120px, 1.4fr) minmax(55px, .6fr); align-items: center; gap: 12px; min-height: 59px; padding: 10px 19px; border-bottom: 1px solid #edf1ed; }
        .student-row:last-child { border-bottom: 0; }
        .student-nim { color: var(--green-dark); font-size: 11px; font-weight: 700; }
        .student-name { min-width: 0; overflow: hidden; color: var(--ink); font-size: 12px; font-weight: 700; text-overflow: ellipsis; white-space: nowrap; }
        .student-prodi { overflow: hidden; color: var(--muted); font-size: 11px; text-align: right; text-overflow: ellipsis; white-space: nowrap; }
        .empty { padding: 27px 19px; color: var(--muted); font-size: 12px; }
        .quick-list { padding: 5px 17px 12px; }
        .quick-link { min-height: 62px; display: flex; align-items: center; gap: 13px; padding: 10px 2px; color: var(--ink); text-decoration: none; border-bottom: 1px solid #edf1ed; }
        .quick-link:last-child { border-bottom: 0; }
        .quick-icon { width: 34px; height: 34px; flex: 0 0 34px; display: grid; place-items: center; background: #edf4e2; color: var(--green-dark); font-size: 17px; }
        .quick-link strong { display: block; font-size: 12px; }
        .quick-link small { display: block; margin-top: 4px; color: var(--muted); font-size: 10px; }
        .quick-link:hover strong { color: var(--green); }
        .status-line { display: flex; align-items: center; gap: 8px; margin: 0 17px 17px; padding: 11px 12px; background: #f2f7f2; color: #53665e; font-size: 10px; }
        .status-dot { width: 7px; height: 7px; flex: 0 0 7px; background: #3b9c68; border-radius: 50%; }
        .footer { margin-top: 22px; color: #89968f; font-size: 10px; }
        @media (max-width: 950px) {
            .shell { grid-template-columns: 72px minmax(0, 1fr); }
            .sidebar { align-items: center; padding-inline: 10px; }
            .brand { padding: 0 0 30px; }
            .brand-copy, .nav-label, .nav-text, .sidebar-foot { display: none; }
            .nav-link { justify-content: center; width: 48px; padding: 0; }
            .welcome { align-items: flex-start; flex-direction: column; }
        }
        @media (max-width: 680px) {
            .shell { display: block; }
            .sidebar { position: sticky; z-index: 4; top: 0; height: 58px; flex-direction: row; justify-content: space-between; padding: 9px 14px; }
            .brand { padding: 0; }
            .brand-mark { width: 36px; height: 36px; }
            .brand-copy { display: block; }
            .brand-name { font-size: 17px; }
            .brand-sub, .nav-label, .sidebar-foot { display: none; }
            .nav-link { width: auto; min-height: 38px; padding: 0 10px; }
            .nav-text { display: inline; font-size: 11px; }
            .main { padding: 20px 14px 30px; }
            .topline { margin-bottom: 19px; }
            .top-actions { gap: 7px; }
            .local-tag { display: none; }
            .user-name { max-width: 90px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
            .welcome { min-height: 0; gap: 21px; padding: 25px 21px; }
            .welcome::after { right: 2px; bottom: -49px; font-size: 190px; }
            .welcome-actions { width: 100%; }
            .button { flex: 1 1 auto; }
            .section-heading { margin-top: 24px; }
            .stats { grid-template-columns: 1fr 1fr; }
            .stat { min-height: 85px; padding: 15px; border-bottom: 1px solid var(--line); }
            .stat:nth-child(2) { border-right: 0; }
            .stat:last-child { grid-column: 1 / -1; border-bottom: 0; }
            .content-grid { grid-template-columns: 1fr; }
            .student-row { grid-template-columns: minmax(75px, .8fr) minmax(105px, 1.3fr) minmax(48px, .7fr); gap: 8px; padding-inline: 13px; }
            .panel-head { padding-inline: 14px; }
        }
    </style>
</head>
<body>
<?php
$authUser    = session()->get('auth_user');
$displayName = trim((string) ($authUser['name'] ?? ''));
$welcomeName = $displayName === '' ? 'Pengguna' : explode(' ', $displayName, 2)[0];
?>
<div class="shell">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-mark">S</div>
            <div class="brand-copy">
                <div class="brand-name">SIAKAD</div>
                <div class="brand-sub">Akademik kampus</div>
            </div>
        </div>
        <div class="nav-label">Akademik</div>
        <a class="nav-link active" href="<?= esc(site_url('dashboard'), 'attr') ?>" aria-current="page">
            <span class="nav-icon" aria-hidden="true">⌂</span>
            <span class="nav-text">Beranda</span>
        </a>
        <a class="nav-link" href="<?= esc(site_url('mahasiswa'), 'attr') ?>">
            <span class="nav-icon" aria-hidden="true">▤</span>
            <span class="nav-text">Data mahasiswa</span>
        </a>
        <?php if (($authUser['role'] ?? '') === 'admin'): ?>
        <div class="nav-label" style="margin-top: 20px">Administrasi</div>
        <a class="nav-link" href="<?= esc(site_url('users'), 'attr') ?>"><span class="nav-icon" aria-hidden="true">♙</span><span class="nav-text">Pengguna</span></a>
        <?php endif ?>
        <div class="sidebar-foot">Sistem informasi akademik<br>Database lokal · siakad</div>
    </aside>

    <main class="main">
        <div class="topline">
            <div class="crumb">SIAKAD <span aria-hidden="true">/</span> <strong>Beranda</strong></div>
            <div class="top-actions"><a class="landing-link" href="<?= esc(site_url(), 'attr') ?>">← Kembali ke landing page</a><div class="local-tag">DATABASE LOKAL</div><span class="user-name"><?= esc($authUser['name'] ?? '') ?></span><form method="post" action="<?= esc(site_url('logout'), 'attr') ?>"><?= csrf_field() ?><button class="logout" type="submit">Keluar</button></form></div>
        </div>

        <?php if ($error): ?><div class="notice error" role="alert"><?= esc($error) ?></div><?php endif ?>

        <section class="welcome" aria-labelledby="page-title">
            <div class="welcome-copy">
                <p class="eyebrow">Sistem informasi akademik</p>
                <h1 id="page-title">Selamat datang, <?= esc($welcomeName) ?></h1>
                <p>Ringkasan data mahasiswa dan akses cepat untuk mengelola informasi akademik kampus Anda.</p>
            </div>
            <div class="welcome-actions">
                <a class="button" href="<?= esc(site_url('mahasiswa'), 'attr') ?>">Lihat data mahasiswa <span aria-hidden="true">→</span></a>
                <a class="button secondary" href="<?= esc(site_url('mahasiswa?create=1'), 'attr') ?>"><span aria-hidden="true">+</span> Tambah mahasiswa</a>
            </div>
        </section>

        <section class="section-heading" aria-label="Judul ringkasan">
            <div>
                <h2>Ringkasan akademik</h2>
                <p>Ikhtisar data yang tersimpan di database lokal.</p>
            </div>
        </section>
        <section class="stats" aria-label="Statistik akademik">
            <div class="stat">
                <div class="stat-label">Total mahasiswa</div>
                <div class="stat-value"><?= number_format($total, 0, ',', '.') ?></div>
            </div>
            <div class="stat">
                <div class="stat-label">Cuplikan data</div>
                <div class="stat-value"><?= number_format(count($recentRows), 0, ',', '.') ?><span class="stat-note">mahasiswa</span></div>
            </div>
            <div class="stat">
                <div class="stat-label">Sumber data</div>
                <div class="stat-value">MySQL<span class="stat-note">siakad</span></div>
            </div>
        </section>

        <div class="content-grid">
            <section class="panel" aria-labelledby="student-heading">
                <div class="panel-head">
                    <div>
                        <h2 id="student-heading">Data mahasiswa</h2>
                        <div class="panel-meta">Menampilkan hingga lima data dari database.</div>
                    </div>
                    <a class="text-link" href="<?= esc(site_url('mahasiswa'), 'attr') ?>">Buka daftar <span aria-hidden="true">→</span></a>
                </div>
                <?php if ($recentRows === []): ?>
                    <div class="empty">Belum ada data mahasiswa. Tambahkan data pertama untuk memulai.</div>
                <?php else: ?>
                    <ul class="student-list">
                        <?php foreach ($recentRows as $row): ?>
                            <li class="student-row">
                                <span class="student-nim"><?= esc($row['nim']) ?></span>
                                <span class="student-name"><?= esc($row['nama_mahasiswa']) ?></span>
                                <span class="student-prodi"><?= esc($row['prodi']) ?></span>
                            </li>
                        <?php endforeach ?>
                    </ul>
                <?php endif ?>
            </section>

            <section class="panel" aria-labelledby="quick-heading">
                <div class="panel-head">
                    <div>
                        <h2 id="quick-heading">Akses cepat</h2>
                        <div class="panel-meta">Pintasan pengelolaan akademik.</div>
                    </div>
                </div>
                <div class="quick-list">
                    <a class="quick-link" href="<?= esc(site_url('mahasiswa?create=1'), 'attr') ?>">
                        <span class="quick-icon" aria-hidden="true">+</span>
                        <span><strong>Tambah mahasiswa</strong><small>Masukkan data baru ke daftar.</small></span>
                    </a>
                    <a class="quick-link" href="<?= esc(site_url('mahasiswa'), 'attr') ?>">
                        <span class="quick-icon" aria-hidden="true">▤</span>
                        <span><strong>Kelola data</strong><small>Cari, edit, atau hapus mahasiswa.</small></span>
                    </a>
                </div>
                <div class="status-line"><span class="status-dot" aria-hidden="true"></span>Terhubung ke database MySQL lokal</div>
            </section>
        </div>
        <footer class="footer">SIAKAD <span aria-hidden="true">·</span> Sistem informasi akademik</footer>
    </main>
</div>
</body>
</html>
