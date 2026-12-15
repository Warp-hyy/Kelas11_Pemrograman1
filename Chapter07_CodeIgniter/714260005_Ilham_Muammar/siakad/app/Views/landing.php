<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIAKAD - Sistem Informasi Akademik</title>
    <style>
        :root{--navy:#13263d;--blue:#174a8b;--cyan:#ffad42;--ink:#17263d;--muted:#5e6f84;--line:#dce4ee}
        *{box-sizing:border-box}body{margin:0;font-family:"Segoe UI",Arial,sans-serif;background:#fff;color:var(--ink)}
        a{text-decoration:none}.topbar{height:74px;background:var(--navy);border-bottom:1px solid #243b56;display:flex;align-items:center;justify-content:space-between;padding:0 max(24px,calc((100% - 1160px)/2))}
        .brand{display:flex;align-items:center;gap:11px;color:#fff;font-weight:750;font-size:18px}.brand-mark{width:38px;height:38px;border-radius:11px;background:var(--cyan);color:var(--navy);display:grid;place-items:center}
        .nav{display:flex;align-items:center;gap:25px}.nav a{font-size:14px;color:#d8e6ed}.nav .nav-cta{padding:10px 15px;border-radius:7px;background:#c75f00;color:#fff;font-weight:650}
        .hero{max-width:1160px;margin:0 auto;padding:82px 24px 70px;display:grid;grid-template-columns:1.04fr .96fr;align-items:center;gap:55px;min-height:510px}
        .eyebrow{display:inline-flex;align-items:center;gap:8px;color:var(--blue);font-size:13px;font-weight:700;letter-spacing:.08em;text-transform:uppercase}.dot{width:8px;height:8px;background:#c75f00;border-radius:50%}
        h1{font-size:clamp(38px,5vw,58px);line-height:1.08;letter-spacing:-.04em;color:var(--navy);margin:18px 0}
        .lead{max-width:540px;font-size:17px;line-height:1.7;color:var(--muted);margin:0}
        .actions{display:flex;flex-wrap:wrap;gap:12px;margin-top:30px}.btn{display:inline-flex;align-items:center;justify-content:center;padding:13px 18px;border-radius:8px;font-size:14px;font-weight:700}
        .btn-primary{background:#c75f00;color:#fff;box-shadow:0 6px 16px rgba(199,95,0,.2)}.btn-outline{border:1px solid #9db8dc;color:var(--blue);background:#fff}
        .visual{position:relative;min-height:340px;border-radius:24px;padding:27px;background:linear-gradient(140deg,#eef3f9,#f8fafc 65%,#e8eef6);overflow:hidden}
        .visual::before,.visual::after{content:"";position:absolute;border-radius:50%;background:rgba(255,255,255,.55)}.visual::before{width:250px;height:250px;right:-60px;top:-95px}.visual::after{width:180px;height:180px;left:-75px;bottom:-105px}
        .window{position:relative;z-index:1;background:#fff;border:1px solid rgba(19,38,61,.08);border-radius:13px;box-shadow:0 20px 55px rgba(19,38,61,.15);overflow:hidden}
        .window-top{height:42px;border-bottom:1px solid #edf1f3;display:flex;align-items:center;padding:0 14px;gap:6px}.window-top i{width:7px;height:7px;border-radius:50%;background:#c9d6dc}.window-title{margin-left:7px;color:#687987;font-size:11px}
        .window-body{padding:18px}.mini-label{font-size:11px;color:#6b7b88}.mini-total{display:flex;justify-content:space-between;align-items:center;margin-top:5px}
        .mini-total strong{font-size:27px;color:var(--navy)}.mini-chip{font-size:10px;background:#e8f7ef;color:#247746;border-radius:20px;padding:5px 8px}
        .mini-table{width:100%;border-collapse:collapse;margin-top:16px;font-size:10px}.mini-table th{text-align:left;color:#768592;padding:8px 7px;border-bottom:1px solid #e8eef1}.mini-table td{padding:10px 7px;border-bottom:1px solid #f0f3f5;color:#354454}.avatar{display:inline-grid;place-items:center;width:22px;height:22px;background:#e8f3f7;border-radius:6px;color:var(--blue);font-weight:700;margin-right:5px}
        .features{background:#fff;border-top:1px solid #e6ebf1;padding:48px 24px 58px}.feature-wrap{max-width:1160px;margin:0 auto}.section-heading{text-align:center;margin:0 0 28px}.section-heading h2{color:var(--navy);font-size:25px;margin:0 0 8px}.section-heading p{color:var(--muted);margin:0;font-size:14px}
        .feature-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}.feature{border:1px solid var(--line);border-radius:11px;padding:20px;background:#fff}.feature-icon{display:grid;place-items:center;width:37px;height:37px;border-radius:9px;background:#edf2f8;color:var(--blue);font-size:12px;font-weight:750}
        .feature h3{margin:14px 0 7px;font-size:16px;color:var(--navy)}.feature p{margin:0;color:var(--muted);font-size:13px;line-height:1.6}
        .bottom-cta{max-width:1160px;margin:36px auto 58px;padding:0 24px}.cta-box{background:var(--navy);color:#fff;border-radius:13px;padding:28px 32px;display:flex;justify-content:space-between;align-items:center;gap:20px}.cta-box h2{font-size:20px;margin:0 0 5px}.cta-box p{margin:0;color:#d8e6ed;font-size:14px}.cta-box .btn{background:var(--cyan);color:var(--navy);white-space:nowrap}
        footer{border-top:1px solid #e6ebf1;padding:20px 24px;text-align:center;color:var(--muted);font-size:12px}
        @media(max-width:800px){.hero{grid-template-columns:1fr;padding-top:55px;gap:34px}.visual{min-height:300px}.feature-grid{grid-template-columns:1fr}.cta-box{align-items:flex-start;flex-direction:column}}
        @media(max-width:520px){.topbar{padding:0 16px}.nav{gap:10px}.nav a:not(.nav-cta){display:none}.hero{padding:45px 18px}.visual{padding:18px;min-height:280px}.mini-table{font-size:9px}.features{padding:38px 18px}.bottom-cta{padding:0 18px}}
    </style>
</head>
<body>
<header class="topbar">
    <a class="brand" href="<?= site_url('/') ?>"><span class="brand-mark">S</span><span>SIAKAD</span></a>
    <nav class="nav" aria-label="Navigasi utama">
        <a href="#fitur">Fitur</a>
        <?php if ($loggedIn): ?>
            <a href="<?= site_url('dashboard') ?>">Dashboard</a>
            <a href="<?= site_url('mahasiswa') ?>">Data Mahasiswa</a>
            <a class="nav-cta" href="<?= site_url('logout') ?>">Keluar</a>
        <?php else: ?>
            <a href="<?= site_url('login') ?>">Data Mahasiswa</a>
            <a href="<?= site_url('register') ?>">Daftar</a>
            <a class="nav-cta" href="<?= site_url('login') ?>">Masuk Dashboard</a>
        <?php endif ?>
    </nav>
</header>
<main>
    <section class="hero">
        <div>
            <div class="eyebrow"><span class="dot"></span>Sistem Informasi Akademik</div>
            <h1>Kelola data akademik dengan lebih mudah.</h1>
            <p class="lead">Satu tempat untuk melihat dan mengelola data mahasiswa. Informasi tersimpan terhubung langsung ke database akademik Anda.</p>
            <div class="actions">
                <a class="btn btn-primary" href="<?= site_url('login') ?>">Buka Dashboard <span aria-hidden="true">&nbsp;→</span></a>
                <a class="btn btn-outline" href="<?= site_url('login') ?>">Lihat Data Mahasiswa</a>
            </div>
        </div>
        <div class="visual" aria-label="Pratinjau dashboard mahasiswa">
            <div class="window">
                <div class="window-top"><i></i><i></i><i></i><span class="window-title">Dashboard · SIAKAD</span></div>
                <div class="window-body">
                    <div class="mini-label">Total Mahasiswa</div>
                    <div class="mini-total"><strong><?= esc($totalMahasiswa) ?></strong><span class="mini-chip">Database kelas1a</span></div>
                    <table class="mini-table">
                        <thead><tr><th>MAHASISWA</th><th>KELAS</th><th>STATUS</th></tr></thead>
                        <tbody>
                            <tr><td><span class="avatar">M</span>Data mahasiswa</td><td>Akademik</td><td>Terhubung</td></tr>
                            <tr><td><span class="avatar">D</span>Data terpusat</td><td>kelas1a</td><td>Aktif</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
    <section class="features" id="fitur">
        <div class="feature-wrap">
            <div class="section-heading"><h2>Pengelolaan akademik lebih praktis</h2><p>Fitur inti untuk mengelola data mahasiswa sehari-hari.</p></div>
            <div class="feature-grid">
                <article class="feature"><span class="feature-icon">DB</span><h3>Terhubung ke database</h3><p>Data dibaca langsung dari database kelas1a, tanpa menyalin atau mengganti struktur tabel Anda.</p></article>
                <article class="feature"><span class="feature-icon">CRUD</span><h3>Kelola data mahasiswa</h3><p>Tambah, lihat, ubah, dan hapus data mahasiswa melalui halaman pengelolaan.</p></article>
                <article class="feature"><span class="feature-icon">Cari</span><h3>Pencarian cepat</h3><p>Temukan mahasiswa berdasarkan NIM, nama, kelas, atau program studi.</p></article>
            </div>
        </div>
    </section>
    <section class="bottom-cta">
        <div class="cta-box"><div><h2>Siap mengelola data mahasiswa?</h2><p>Masuk untuk melihat ringkasan dan mengelola data.</p></div><a class="btn" href="<?= site_url('login') ?>">Masuk Dashboard →</a></div>
    </section>
</main>
<footer>SIAKAD · Sistem Informasi Akademik</footer>
</body>
</html>
