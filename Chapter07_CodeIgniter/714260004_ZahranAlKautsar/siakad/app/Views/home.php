<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Informasi Akademik</title>
    <style {csp-style-nonce}>
        :root {
            color-scheme: light;
            --ink: #1f2933;
            --muted: #64707d;
            --line: #d9dee4;
            --surface: #fff;
            --canvas: #edf1f4;
            --nav: #172b3a;
            --accent: #c75d35;
            font-family: "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background: var(--canvas);
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--canvas); }
        a { color: inherit; }
        body { min-height: 100vh; display: grid; grid-template-columns: 238px minmax(0, 1fr); }
        .sidebar { position: fixed; inset: 0 auto 0 0; width: 238px; padding: 22px 18px; background: var(--nav); color: #fff; }
        .brand { display: flex; align-items: center; gap: 10px; color: #fff; font-size: 15px; font-weight: 700; text-decoration: none; }
        .brand-title { color: #fff; font-size: 14px; font-weight: 800; letter-spacing: .035em; }
        .brand small { display: block; margin-top: 2px; color: #9eb0bd; font-size: 10px; font-weight: 500; letter-spacing: 0; }
        .sidebar-label { margin: 34px 8px 8px; color: #7f939f; font-size: 10px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
        nav { display: flex; flex-direction: column; gap: 3px; }
        nav a { padding: 10px 11px; border-left: 2px solid transparent; color: #bdc9d1; font-size: 13px; text-decoration: none; }
        nav a:hover, nav a.active { border-left-color: var(--accent); background: #ffffff0a; color: #fff; }
        .sidebar-footer { position: absolute; right: 18px; bottom: 22px; left: 18px; padding-top: 14px; border-top: 1px solid #ffffff20; color: #7f939f; font-size: 11px; line-height: 1.5; }
        .workspace { grid-column: 2; min-width: 0; }
        .topbar { height: 58px; padding: 0 34px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid var(--line); background: var(--surface); }
        .breadcrumb { color: var(--muted); font-size: 12px; }
        .topbar-user { color: #475462; font-size: 12px; }
        main { width: min(100% - 68px, 980px); margin: 46px auto 70px; }
        .intro { padding-bottom: 28px; border-bottom: 1px solid var(--line); }
        .eyebrow { margin: 0 0 9px; color: var(--accent); font-size: 11px; font-weight: 750; letter-spacing: .08em; text-transform: uppercase; }
        h1 { margin: 0; color: var(--ink); font-size: clamp(28px, 4vw, 38px); line-height: 1.15; letter-spacing: -.025em; }
        .description { max-width: 700px; margin: 14px 0 22px; color: var(--muted); font-size: 14px; line-height: 1.65; }
        .actions { display: flex; flex-wrap: wrap; gap: 9px; }
        .button { display: inline-flex; min-height: 38px; align-items: center; justify-content: center; padding: 0 15px; border: 1px solid var(--accent); border-radius: 3px; background: var(--accent); color: #fff; font-size: 13px; font-weight: 700; text-decoration: none; }
        .button:hover { background: #a94c2c; }
        .button-outline { background: var(--surface); color: #334150; border-color: #bcc4cc; }
        .button-outline:hover { background: #f6f8f9; }
        .section { padding-top: 28px; }
        .section h2 { margin: 0 0 14px; font-size: 16px; }
        .menu-list { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); border-top: 1px solid var(--line); border-left: 1px solid var(--line); }
        .menu-item { min-height: 112px; padding: 18px; border-right: 1px solid var(--line); border-bottom: 1px solid var(--line); background: var(--surface); }
        .menu-item h3 { margin: 0 0 7px; font-size: 14px; }
        .menu-item p { margin: 0; color: var(--muted); font-size: 13px; line-height: 1.55; }
        footer { padding: 18px 34px; border-top: 1px solid var(--line); color: var(--muted); font-size: 11px; }
        @media (max-width: 600px) {
            body { display: block; }
            .sidebar { position: static; width: auto; padding: 16px 18px; }
            .sidebar-label, .sidebar-footer { display: none; }
            nav { margin-top: 14px; flex-direction: row; overflow-x: auto; }
            nav a { white-space: nowrap; border-left: 0; border-bottom: 2px solid transparent; }
            nav a:hover, nav a.active { border-bottom-color: var(--accent); }
            .workspace { min-height: 100vh; }
            .topbar { height: 48px; padding: 0 18px; }
            main { width: min(100% - 36px, 980px); margin: 34px auto 50px; }
            .menu-list { grid-template-columns: 1fr; }
            footer { padding: 16px 18px; }
        }
    </style>
</head>
<body>
    <?= view('components/loading') ?>
    <aside class="sidebar">
        <a class="brand" href="<?= site_url('/') ?>">
            <span class="brand-title">DATA MAHASISWA</span>
            <span><small>SIAKAD · Sistem Informasi Akademik</small></span>
        </a>
        <p class="sidebar-label">Navigasi</p>
        <nav aria-label="Navigasi utama">
            <a class="active" href="<?= site_url('/') ?>">Ringkasan</a>
            <?php if (session()->get('user') !== null): ?>
                <a href="<?= site_url('mahasiswa') ?>">Data mahasiswa</a>
            <?php else: ?>
                <a href="<?= site_url('login') ?>">Masuk</a>
                <a href="<?= site_url('register') ?>">Registrasi</a>
            <?php endif ?>
        </nav>
        <div class="sidebar-footer">SIAKAD<br>Versi 1.0</div>
    </aside>

    <div class="workspace">
        <header class="topbar">
            <span class="breadcrumb">Beranda / Ringkasan</span>
            <span class="topbar-user"><?= session()->get('user')['name'] ?? 'Pengguna umum' ?></span>
        </header>

        <main>
            <section class="intro">
                <p class="eyebrow">Panel akademik</p>
                <h1>Ringkasan akademik</h1>
                <p class="description">Kelola daftar mahasiswa, pembaruan informasi, dan pencarian data dari satu ruang kerja.</p>
                <div class="actions">
                    <?php if (session()->get('user') !== null): ?>
                        <a class="button" href="<?= site_url('mahasiswa') ?>">Buka data mahasiswa</a>
                    <?php else: ?>
                        <a class="button" href="<?= site_url('login') ?>">Masuk</a>
                        <a class="button button-outline" href="<?= site_url('register') ?>">Buat akun</a>
                    <?php endif ?>
                </div>
            </section>

            <section class="section" aria-labelledby="menu-title">
                <h2 id="menu-title">Pekerjaan rutin</h2>
                <div class="menu-list">
                    <article class="menu-item">
                        <h3>Data mahasiswa</h3>
                        <p>Telusuri daftar, lihat detail, dan temukan data berdasarkan NIM atau nama.</p>
                    </article>
                    <article class="menu-item">
                        <h3>Pengelolaan informasi</h3>
                        <p>Tambah, ubah, atau hapus data mahasiswa sesuai kebutuhan.</p>
                    </article>
                </div>
            </section>
        </main>

        <footer>Sistem Informasi Akademik · Modul Data Mahasiswa</footer>
    </div>
</body>
</html>
