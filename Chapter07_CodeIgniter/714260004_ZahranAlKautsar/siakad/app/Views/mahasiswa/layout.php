<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> | Sistem Informasi Akademik</title>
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
            --red: #b42318;
            font-family: Arial, Helvetica, sans-serif;
        }
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; display: grid; grid-template-columns: 238px minmax(0, 1fr); background: var(--canvas); color: var(--ink); }
        a { color: inherit; text-decoration: none; }
        button, input { font: inherit; }
        .sidebar { position: fixed; inset: 0 auto 0 0; width: 238px; padding: 22px 18px; background: var(--nav); color: #fff; }
        .brand { display: flex; align-items: center; gap: 10px; color: #fff; font-size: 15px; font-weight: 700; }
        .brand-title { color: #fff; font-size: 14px; font-weight: 800; letter-spacing: .035em; }
        .brand small { display: block; margin-top: 2px; color: #9eb0bd; font-size: 10px; font-weight: 500; letter-spacing: 0; }
        .sidebar-label { margin: 34px 8px 8px; color: #7f939f; font-size: 10px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; }
        .main-nav { display: flex; flex-direction: column; gap: 3px; }
        .nav-link { padding: 10px 11px; border-left: 2px solid transparent; color: #bdc9d1; font-size: 13px; }
        .nav-link:hover, .nav-link.active { border-left-color: var(--accent); background: #ffffff0a; color: #fff; }
        .logout-form { margin-top: 8px; padding-top: 8px; border-top: 1px solid #ffffff20; }
        .top-link { padding: 10px 11px; border: 0; background: none; color: #bdc9d1; font-size: 13px; cursor: pointer; }
        .top-link:hover { color: #fff; }
        .user-name { position: absolute; right: 18px; bottom: 22px; left: 18px; padding-top: 14px; border-top: 1px solid #ffffff20; color: #9eb0bd; font-size: 11px; }
        .workspace { grid-column: 2; min-width: 0; }
        .topbar { height: 58px; padding: 0 34px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid var(--line); background: var(--surface); }
        .breadcrumb { color: var(--muted); font-size: 12px; }
        .topbar-note { color: #475462; font-size: 12px; }
        main { width: min(100% - 68px, 980px); margin: 38px auto 58px; }
        .page-heading { display: flex; justify-content: space-between; align-items: center; gap: 20px; margin-bottom: 22px; }
        .eyebrow { margin: 0 0 7px; color: var(--accent); font-size: 11px; font-weight: 750; letter-spacing: .1em; text-transform: uppercase; }
        h1 { margin: 0; font-size: clamp(26px, 3vw, 34px); letter-spacing: -.02em; }
        .subtitle { margin: 7px 0 0; color: var(--muted); font-size: 14px; }
        .button { display: inline-flex; align-items: center; justify-content: center; min-height: 40px; padding: 0 14px; border: 1px solid var(--accent); border-radius: 3px; background: var(--accent); color: #fff; font-size: 13px; font-weight: 700; cursor: pointer; }
        .button:hover { background: #a94c2c; }
        .button-secondary { background: var(--surface); color: var(--accent); }
        .button-secondary:hover { background: #f6f8f9; }
        .button-danger { min-height: 32px; padding: 0 9px; border-color: #f0b7b2; background: #fff; color: var(--red); }
        .button-danger:hover { background: #fff1f0; }
        .notice { margin: 0 0 16px; padding: 12px 14px; border: 1px solid #b7d7c2; border-radius: 6px; background: #f2faf5; color: #24633b; font-size: 13px; }
        .summary { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; padding: 15px; border: 1px solid var(--line); border-left: 3px solid var(--accent); background: var(--surface); }
        .summary-icon { display: grid; width: 38px; height: 38px; place-items: center; border: 1px solid #bcc4cc; color: var(--accent); font-size: 11px; font-weight: 750; }
        .summary strong { display: block; font-size: 19px; }
        .summary span { color: var(--muted); font-size: 12px; }
        .card { overflow: hidden; border: 1px solid var(--line); background: var(--surface); }
        .toolbar { min-height: 60px; padding: 11px 14px; display: flex; align-items: center; justify-content: space-between; gap: 12px; border-bottom: 1px solid var(--line); }
        .toolbar-title { font-size: 14px; font-weight: 700; }
        .search { display: flex; align-items: center; gap: 7px; width: min(360px, 100%); }
        .search input, .field input { width: 100%; min-height: 40px; padding: 0 11px; border: 1px solid #cbc7bc; border-radius: 2px; background: #fff; color: var(--ink); outline: none; }
        .search input:focus, .field input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px #c75d3514; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; min-width: 740px; }
        th { padding: 12px 14px; background: #f4f1ea; color: #625f57; font-size: 11px; font-weight: 700; text-align: left; text-transform: uppercase; letter-spacing: .035em; }
        td { padding: 13px 14px; border-top: 1px solid #ebe7de; color: #383735; font-size: 13px; vertical-align: middle; }
        tbody tr:hover { background: #fcfaf5; }
        .student-name { font-weight: 700; }
        .nim { color: #68736e; font-variant-numeric: tabular-nums; }
        .class-tag { color: #35413c; }
        .actions { display: flex; align-items: center; gap: 7px; }
        .action-link { display: inline-grid; min-height: 32px; place-items: center; padding: 0 9px; border: 1px solid var(--line); border-radius: 5px; color: #35405a; font-size: 12px; }
        .action-link:hover { background: #f4f6f8; }
        .empty { padding: 36px 18px; color: var(--muted); text-align: center; }
        .empty strong { display: block; margin-bottom: 5px; color: var(--ink); }
        .form-card { max-width: 720px; padding: 22px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .field { display: flex; flex-direction: column; gap: 6px; }
        .field-wide { grid-column: 1 / -1; }
        .field label { color: #35405a; font-size: 13px; font-weight: 700; }
        .field small { color: var(--muted); font-size: 12px; line-height: 1.5; }
        .field-error { color: var(--red); font-size: 12px; }
        .form-actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 21px; padding-top: 16px; border-top: 1px solid var(--line); }
        .error-list { margin-bottom: 16px; padding: 12px 14px; border: 1px solid #f0b7b2; border-radius: 6px; background: #fff7f6; color: var(--red); font-size: 13px; }
        .error-list ul { margin: 6px 0 0; padding-left: 18px; }
        footer { padding: 18px 34px; border-top: 1px solid var(--line); color: var(--muted); font-size: 11px; }
        @media (max-width: 640px) {
            body { display: block; }
            .sidebar { position: static; width: auto; padding: 16px 18px; }
            .sidebar-label, .user-name { display: none; }
            .main-nav { margin-top: 14px; flex-direction: row; overflow-x: auto; }
            .nav-link { white-space: nowrap; border-left: 0; border-bottom: 2px solid transparent; }
            .nav-link:hover, .nav-link.active { border-bottom-color: var(--accent); }
            .logout-form { margin: 0; padding: 0; border: 0; }
            .workspace { min-height: 100vh; }
            .topbar { height: 48px; padding: 0 18px; }
            main { width: min(100% - 36px, 980px); margin-top: 25px; }
            .page-heading { align-items: flex-start; flex-direction: column; }
            .toolbar { align-items: stretch; flex-direction: column; }
            .search { width: 100%; }
            .form-card { padding: 17px; }
            .form-grid { grid-template-columns: 1fr; }
            .field-wide { grid-column: auto; }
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
        <nav class="main-nav" aria-label="Navigasi utama">
            <a class="nav-link" href="<?= site_url('/') ?>">Ringkasan</a>
            <a class="nav-link active" href="<?= site_url('mahasiswa') ?>" aria-current="page">Data mahasiswa</a>
            <form class="logout-form" method="post" action="<?= site_url('logout') ?>">
                <?= csrf_field() ?>
                <button class="top-link" type="submit">Keluar</button>
            </form>
        </nav>
        <?php if (($user = session()->get('user')) !== null): ?>
            <span class="user-name">Login sebagai <?= esc($user['name']) ?></span>
        <?php endif ?>
    </aside>

    <div class="workspace">
        <header class="topbar">
            <span class="breadcrumb">SIAKAD / Data mahasiswa</span>
            <span class="topbar-note">Sistem Akademik</span>
        </header>
        <main><?= $content ?></main>
        <footer>SIAKAD · Modul Data Mahasiswa</footer>
    </div>
</body>
</html>
