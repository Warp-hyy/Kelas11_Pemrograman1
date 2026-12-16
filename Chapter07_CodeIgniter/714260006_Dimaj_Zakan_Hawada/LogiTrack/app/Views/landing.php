<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LogiTrack - Manajemen Barang</title>
    <style>
        :root {
            --navy:#0f172a;
            --primary:#2563eb;
            --primary-dark:#1d4ed8;
            --muted:#64748b;
            --line:#e2e8f0;
        }
        * { box-sizing:border-box; }
        body { margin:0; color:var(--navy); font-family:Arial,sans-serif; background:#f8fafc; }
        .site-header { background:#fff; border-bottom:1px solid var(--line); }
        .wrap { max-width:1180px; margin:auto; padding:0 24px; }
        .nav { min-height:76px; display:flex; align-items:center; justify-content:space-between; gap:20px; }
        .brand { display:flex; align-items:center; gap:12px; color:var(--navy); text-decoration:none; font-size:22px; font-weight:800; }
        .brand-mark { display:grid; place-items:center; width:40px; height:40px; border-radius:10px; background:var(--primary); color:#fff; }
        .nav-actions { display:flex; gap:10px; }
        .btn { display:inline-flex; align-items:center; justify-content:center; padding:11px 18px; border-radius:9px; background:var(--primary); color:#fff; text-decoration:none; font-weight:700; }
        .btn:hover { background:var(--primary-dark); }
        .btn.secondary { background:#e2e8f0; color:#334155; }
        .hero { background:var(--navy); color:#fff; padding:88px 0 96px; }
        .hero-grid { display:grid; grid-template-columns:1.15fr .85fr; gap:64px; align-items:center; }
        .eyebrow { display:inline-block; margin-bottom:18px; color:#93c5fd; font-weight:700; font-size:14px; letter-spacing:.08em; text-transform:uppercase; }
        h1 { margin:0; max-width:720px; font-size:48px; line-height:1.12; }
        .hero p { max-width:660px; margin:22px 0 30px; color:#cbd5e1; font-size:18px; line-height:1.7; }
        .hero-actions { display:flex; gap:12px; flex-wrap:wrap; }
        .hero .btn.secondary { background:#334155; color:#fff; }
        .preview { padding:26px; border:1px solid #334155; border-radius:18px; background:#1e293b; box-shadow:0 24px 60px rgba(0,0,0,.24); }
        .preview-top { display:flex; gap:7px; margin-bottom:22px; }
        .dot { width:10px; height:10px; border-radius:50%; background:#64748b; }
        .preview-title { width:45%; height:14px; margin-bottom:24px; border-radius:7px; background:#94a3b8; }
        .preview-row { display:grid; grid-template-columns:1fr 1fr 1fr; gap:10px; padding:15px 0; border-top:1px solid #334155; }
        .preview-line { height:10px; border-radius:5px; background:#475569; }
        .preview-line:first-child { background:#60a5fa; }
        .features { padding:72px 0; }
        .section-title { margin:0 0 34px; font-size:30px; text-align:center; }
        .feature-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; }
        .feature { padding:26px; border:1px solid var(--line); border-radius:14px; background:#fff; box-shadow:0 8px 24px rgba(15,23,42,.05); }
        .feature-icon { display:grid; place-items:center; width:44px; height:44px; margin-bottom:18px; border-radius:10px; background:#dbeafe; color:var(--primary); font-weight:800; }
        .feature h2 { margin:0 0 10px; font-size:18px; }
        .feature p { margin:0; color:var(--muted); line-height:1.6; }
        footer { padding:24px 0; border-top:1px solid var(--line); color:var(--muted); text-align:center; }
        @media (max-width:820px) {
            .hero-grid { grid-template-columns:1fr; gap:42px; }
            h1 { font-size:38px; }
            .feature-grid { grid-template-columns:1fr; }
        }
        @media (max-width:540px) {
            .nav { align-items:flex-start; flex-direction:column; padding-top:18px; padding-bottom:18px; }
            .nav-actions, .nav-actions .btn { width:100%; }
            .hero { padding:64px 0; }
            h1 { font-size:32px; }
            .hero p { font-size:16px; }
            .hero-actions, .hero-actions .btn { width:100%; }
        }
    </style>
</head>
<body>
<header class="site-header">
    <div class="wrap nav">
        <a class="brand" href="<?= site_url('/') ?>"><span class="brand-mark">L</span>LogiTrack</a>
        <div class="nav-actions">
            <a class="btn secondary" href="<?= site_url('login') ?>">Masuk</a>
        </div>
    </div>
</header>
<main>
    <section class="hero">
        <div class="wrap hero-grid">
            <div>
                <span class="eyebrow">Manajemen barang sederhana</span>
                <h1>Kelola stok dan inventaris dengan lebih teratur.</h1>
                <p>LogiTrack membantu mencatat barang, kategori, stok, satuan, dan harga dalam satu dashboard yang mudah digunakan.</p>
                <div class="hero-actions">
                    <a class="btn" href="<?= site_url('login') ?>">Masuk ke LogiTrack</a>
                    <a class="btn secondary" href="<?= site_url('dashboard') ?>">Lihat Dashboard</a>
                </div>
            </div>
            <div class="preview" aria-hidden="true">
                <div class="preview-top"><span class="dot"></span><span class="dot"></span><span class="dot"></span></div>
                <div class="preview-title"></div>
                <?php for ($i = 0; $i < 4; $i++): ?>
                    <div class="preview-row">
                        <span class="preview-line"></span><span class="preview-line"></span><span class="preview-line"></span>
                    </div>
                <?php endfor ?>
            </div>
        </div>
    </section>
    <section class="features">
        <div class="wrap">
            <h2 class="section-title">Semua data barang dalam satu tempat</h2>
            <div class="feature-grid">
                <article class="feature">
                    <div class="feature-icon">01</div>
                    <h2>Tambah barang</h2>
                    <p>Catat kode, nama, kategori, stok, satuan, harga, dan deskripsi dengan cepat.</p>
                </article>
                <article class="feature">
                    <div class="feature-icon">02</div>
                    <h2>Cari dengan mudah</h2>
                    <p>Temukan barang berdasarkan kode, nama, atau kategori dari kolom pencarian.</p>
                </article>
                <article class="feature">
                    <div class="feature-icon">03</div>
                    <h2>Edit dan hapus</h2>
                    <p>Perbarui atau hapus data barang kapan saja melalui dashboard LogiTrack.</p>
                </article>
            </div>
        </div>
    </section>
</main>
<footer><div class="wrap">&copy; <?= date('Y') ?> LogiTrack. Manajemen data barang.</div></footer>
</body>
</html>
