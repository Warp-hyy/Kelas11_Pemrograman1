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
            color: var(--ink);
            background: var(--canvas);
        }
        * { box-sizing: border-box; }
        body { min-height: 100vh; margin: 0; display: grid; grid-template-columns: minmax(280px, 42%) minmax(0, 1fr); }
        a { color: var(--accent); }
        .site-header { padding: 42px clamp(28px, 5vw, 68px); display: flex; flex-direction: column; justify-content: space-between; background: var(--nav); color: #fff; }
        .header-inner { display: flex; align-items: center; justify-content: space-between; gap: 20px; }
        .brand { display: flex; align-items: center; gap: 11px; color: #fff; font-size: 15px; font-weight: 750; text-decoration: none; }
        .brand-title { color: #fff; font-size: 14px; font-weight: 800; letter-spacing: .035em; }
        .home-link { color: #bdc9d1; font-size: 12px; font-weight: 600; text-decoration: none; }
        .home-link:hover { color: #fff; }
        .intro-copy { max-width: 360px; }
        .intro-copy strong { display: block; margin-bottom: 10px; font-size: 24px; line-height: 1.25; }
        .intro-copy span { color: #9eb0bd; font-size: 13px; line-height: 1.65; }
        .auth-area { display: flex; flex-direction: column; justify-content: center; padding: 48px clamp(32px, 8vw, 110px); background: var(--canvas); }
        main { width: min(100%, 440px); }
        .form-panel { padding: 32px; border: 1px solid var(--line); border-top: 3px solid var(--accent); background: var(--surface); }
        h1 { margin: 0; font-size: 26px; line-height: 1.25; letter-spacing: -.02em; }
        .subtitle { margin: 9px 0 24px; color: var(--muted); font-size: 14px; line-height: 1.55; }
        .field { display: flex; flex-direction: column; gap: 6px; margin-top: 15px; }
        label { color: #383735; font-size: 13px; font-weight: 700; }
        input { width: 100%; min-height: 42px; padding: 8px 11px; border: 1px solid #cbc7bc; border-radius: 2px; background: #fff; color: var(--ink); font: inherit; }
        input:focus { border-color: var(--accent); outline: none; box-shadow: 0 0 0 3px #c75d3514; }
        .button { width: 100%; min-height: 42px; margin-top: 20px; border: 1px solid var(--accent); border-radius: 2px; background: var(--accent); color: #fff; font: inherit; font-size: 14px; font-weight: 700; cursor: pointer; }
        .button:hover { background: #a94c2c; }
        .error-list { margin: 0 0 16px; padding: 12px 14px; border: 1px solid #f0b7b2; border-radius: 6px; background: #fff7f6; color: var(--red); font-size: 13px; }
        .error-list ul { margin: 6px 0 0; padding-left: 18px; }
        .switch { margin: 18px 0 0; color: var(--muted); text-align: center; font-size: 13px; }
        footer { margin-top: 18px; color: var(--muted); font-size: 11px; }
        @media (max-width: 480px) {
            body { display: block; }
            .site-header { min-height: 0; padding: 18px 20px; }
            .intro-copy { display: none; }
            .brand-text { display: none; }
            .auth-area { min-height: calc(100vh - 72px); padding: 34px 18px; }
            .form-panel { padding: 24px 20px; }
        }
    </style>
</head>
<body>
    <?= view('components/loading') ?>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="<?= site_url('/') ?>"><span class="brand-title">DATA MAHASISWA</span></a>
            <a class="home-link" href="<?= site_url('/') ?>">Kembali</a>
        </div>
        <div class="intro-copy">
            <strong>Data akademik dalam satu tempat.</strong>
            <span>Gunakan akun internal untuk mengakses dan memperbarui data mahasiswa.</span>
        </div>
    </header>
    <div class="auth-area">
        <main>
            <section class="form-panel"><?= $content ?></section>
        </main>
        <footer>SIAKAD · Modul Data Mahasiswa</footer>
    </div>
</body>
</html>
