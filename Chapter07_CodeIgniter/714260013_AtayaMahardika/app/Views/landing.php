<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Sistem informasi manajemen data kapal">
    <title>Kapal | Sistem Manajemen Kapal</title>
    <style>
        :root {
            --ink: #0b1f33;
            --muted: #60758a;
            --navy: #08253f;
            --teal: #18a7a0;
            --sky: #eaf7fa;
            --cream: #fffaf3;
            --line: #dce8ed;
            --white: #fff;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            color: var(--ink);
            background: var(--cream);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }

        .container { max-width: 1180px; margin: auto; padding-inline: 24px; }

        header {
            position: absolute;
            z-index: 10;
            width: 100%;
            color: var(--white);
        }

        nav {
            height: 86px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--white);
            text-decoration: none;
            font-size: 1.15rem;
            font-weight: 800;
            letter-spacing: .02em;
        }

        .brand-mark {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(255,255,255,.35);
            border-radius: 50%;
            background: rgba(255,255,255,.1);
        }

        .nav-links { display: flex; align-items: center; gap: 30px; }
        .nav-links a { color: rgba(255,255,255,.88); text-decoration: none; font-weight: 600; }
        .nav-links a:hover { color: var(--white); }

        .nav-button {
            padding: 11px 18px;
            border: 1px solid rgba(255,255,255,.6);
            border-radius: 8px;
        }

        .hero {
            min-height: 700px;
            display: flex;
            align-items: center;
            color: var(--white);
            background:
                linear-gradient(110deg, rgba(5,31,54,.98) 0%, rgba(6,48,74,.94) 58%, rgba(10,84,99,.72) 100%);
            overflow: hidden;
        }

        .hero-grid {
            width: 100%;
            display: grid;
            grid-template-columns: 1.05fr .95fr;
            align-items: center;
            gap: 50px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 20px;
            color: #94d9d5;
            font-size: .78rem;
            font-weight: 800;
            letter-spacing: .16em;
            text-transform: uppercase;
        }

        .eyebrow::before { content:""; width:38px; height:2px; background:#94d9d5; }

        h1 {
            max-width: 650px;
            margin: 0;
            font-family: Georgia, "Times New Roman", serif;
            font-size: clamp(3.2rem, 6vw, 5.8rem);
            line-height: .98;
            letter-spacing: -.045em;
        }

        .hero-copy {
            max-width: 590px;
            margin: 26px 0 32px;
            color: rgba(255,255,255,.78);
            font-size: 1.08rem;
            line-height: 1.75;
        }

        .actions { display:flex; gap:12px; flex-wrap:wrap; }
        .btn {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            min-height:52px;
            padding:0 22px;
            border-radius:8px;
            text-decoration:none;
            font-weight:800;
            transition:.2s ease;
        }
        .btn-primary { background:var(--teal); color:var(--white); box-shadow:0 10px 30px rgba(24,167,160,.24); }
        .btn-primary:hover { transform:translateY(-2px); background:#22b9b1; }
        .btn-outline { border:1px solid rgba(255,255,255,.5); color:var(--white); }
        .btn-outline:hover { background:rgba(255,255,255,.08); }

        .hero-visual {
            min-height: 440px;
            position: relative;
            display:grid;
            place-items:center;
        }

        .ship-card {
            width: 420px;
            height: 350px;
            position: relative;
            border: 1px solid rgba(255,255,255,.14);
            border-radius: 220px 220px 30px 30px;
            background: linear-gradient(145deg, rgba(255,255,255,.13), rgba(255,255,255,.03));
            box-shadow: inset 0 0 80px rgba(255,255,255,.05), 0 40px 80px rgba(0,0,0,.22);
        }

        .ship {
            position:absolute;
            width:330px;
            height:150px;
            left:45px;
            bottom:72px;
        }
        .hull {
            position:absolute;
            width:250px;
            height:82px;
            right:0;
            bottom:0;
            border-radius:10px 10px 70px 18px;
            background:#f1f6f7;
            transform:skewX(-8deg);
            box-shadow:0 18px 24px rgba(0,0,0,.22);
        }
        .hull::after {
            content:"";
            position:absolute;
            left:-2px;
            bottom:-1px;
            width:175px;
            height:24px;
            border-radius:0 0 60px 18px;
            background:#d6e5e8;
        }
        .deck {
            position:absolute;
            width:155px;
            height:52px;
            right:54px;
            bottom:73px;
            background:#dfeaec;
            clip-path:polygon(16% 0,100% 0,88% 100%,0 100%);
        }
        .tower {
            position:absolute;
            width:54px;
            height:78px;
            right:126px;
            bottom:112px;
            border-radius:5px 5px 0 0;
            background:#c7dadd;
            box-shadow: inset 0 -18px #b3cccf;
        }
        .tower::before {
            content:"";
            position:absolute;
            width:70px;
            height:12px;
            left:-8px;
            top:-12px;
            background:#eef4f5;
            border-radius:3px;
        }
        .mast {
            position:absolute;
            width:4px;
            height:56px;
            right:151px;
            bottom:185px;
            background:#d9e8ea;
        }
        .mast::after {
            content:"";
            position:absolute;
            width:44px;
            height:4px;
            left:-20px;
            top:13px;
            background:#d9e8ea;
        }

        .features {
            background:var(--white);
            border-bottom:1px solid var(--line);
        }
        .feature-grid {
            display:grid;
            grid-template-columns:repeat(3,1fr);
        }
        .feature {
            min-height:180px;
            display:flex;
            align-items:center;
            gap:18px;
            padding:34px;
            border-right:1px solid var(--line);
        }
        .feature:last-child { border-right:0; }
        .feature-icon {
            flex:0 0 54px;
            height:54px;
            display:grid;
            place-items:center;
            border-radius:50%;
            background:var(--sky);
            color:var(--teal);
            font-size:1.35rem;
            font-weight:800;
        }
        .feature h3 { margin:0 0 7px; font-size:1.05rem; }
        .feature p { margin:0; color:var(--muted); line-height:1.55; font-size:.92rem; }
        .about {
            padding:100px 0;
            background:var(--cream);
            scroll-margin-top:24px;
        }
        .about-grid {
            display:grid;
            grid-template-columns:1fr .85fr;
            align-items:center;
            gap:80px;
        }
        .section-kicker {
            margin:0 0 14px;
            color:var(--teal);
            font-size:.78rem;
            font-weight:800;
            letter-spacing:.14em;
            text-transform:uppercase;
        }
        .section-title {
            margin:0 0 18px;
            color:var(--navy);
            font-family:Georgia, "Times New Roman", serif;
            font-size:clamp(2.2rem,4vw,3.5rem);
            line-height:1.08;
            letter-spacing:-.035em;
        }
        .section-copy { margin:0; color:var(--muted); line-height:1.8; }
        .about-panel {
            padding:32px;
            border:1px solid var(--line);
            border-radius:16px;
            background:var(--white);
            box-shadow:0 20px 50px rgba(8,37,63,.07);
        }
        .about-panel h3 { margin:0 0 18px; color:var(--navy); font-size:1.15rem; }
        .about-list { display:grid; gap:16px; margin:0; padding:0; list-style:none; }
        .about-list li { display:flex; gap:12px; align-items:flex-start; color:var(--muted); line-height:1.55; }
        .check { color:var(--teal); font-weight:900; }
        .features {
            padding:90px 0;
            background:var(--sky);
            scroll-margin-top:24px;
        }
        .features-intro { max-width:650px; margin:0 auto 38px; text-align:center; }
        .features .feature-grid { gap:18px; }
        .features .feature {
            min-height:unset;
            align-items:flex-start;
            padding:28px;
            border:1px solid var(--line);
            border-radius:12px;
            background:var(--white);
        }
        .features .feature:last-child { border-right:1px solid var(--line); }

        @media (max-width: 850px) {
            .nav-links { gap:16px; }
            .hero { min-height:640px; padding-top:110px; }
            .hero-grid { grid-template-columns:1fr; text-align:center; }
            .eyebrow { justify-content:center; }
            .hero-copy { margin-inline:auto; }
            .actions { justify-content:center; }
            .hero-visual { display:none; }
            .feature-grid { grid-template-columns:1fr; }
            .feature { border-right:0; border-bottom:1px solid var(--line); }
            .about { padding:72px 0; }
            .about-grid { grid-template-columns:1fr; gap:32px; }
            .features { padding:72px 0; }
        }

        @media (max-width: 520px) {
            .container { padding-inline:18px; }
            nav { height:72px; }
            .brand { gap:7px; font-size:.95rem; }
            .brand-mark { width:34px; height:34px; }
            .nav-links { gap:9px; font-size:.78rem; }
            .nav-button { padding:8px; }
            h1 { font-size:3rem; }
            .hero-copy { font-size:1rem; }
            .actions { flex-direction:column; }
            .btn { width:100%; }
        }
    </style>
</head>
<body>
    <header>
        <nav class="container" aria-label="Navigasi utama">
            <a class="brand" href="<?= base_url('/') ?>" aria-label="Beranda">
                <span class="brand-mark">⚓</span>
                <span>NUSANTARA</span>
            </a>
            <div class="nav-links">
                <a href="#tentang">Tentang</a>
                <a href="#layanan">Layanan</a>
                <?php if (session()->get('auth_logged_in')): ?>
                    <a href="<?= base_url('kapal') ?>">Dashboard</a>
                    <a class="nav-button" href="<?= base_url('profil') ?>">Profil</a>
                <?php else: ?>
                    <a href="<?= base_url('login') ?>">Masuk</a>
                    <a class="nav-button" href="<?= base_url('signup') ?>">Daftar</a>
                <?php endif ?>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero">
            <div class="container hero-grid">
                <div>
                    <div class="eyebrow">Manajemen Armada</div>
                    <h1>Kelola Kapal dengan Lebih Mudah.</h1>
                    <p class="hero-copy">
                        Pusat informasi operasional untuk pencatatan equipment,
                        keterangan aktivitas, dan jam penghentian kapal dalam satu dashboard.
                    </p>
                    <div class="actions">
                        <a class="btn btn-primary" href="<?= base_url('kapal') ?>">Buka Dashboard →</a>
                        <a class="btn btn-outline" href="<?= base_url('kapal/create') ?>">Tambah Data</a>
                    </div>
                </div>

                <div class="hero-visual" aria-hidden="true">
                    <div class="ship-card">
                        <div class="ship">
                            <div class="mast"></div>
                            <div class="tower"></div>
                            <div class="deck"></div>
                            <div class="hull"></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="about" id="tentang">
            <div class="container about-grid">
                <div>
                    <p class="section-kicker">Tentang Kami</p>
                    <h2 class="section-title">Informasi armada yang lebih tertata.</h2>
                    <p class="section-copy">
                        Nusantara adalah aplikasi sederhana untuk membantu pencatatan
                        operasional kapal. Data equipment, keterangan pekerjaan, dan jam
                        stop dikelola dalam satu tempat agar mudah diperbarui dan ditinjau
                        kembali oleh tim.
                    </p>
                </div>
                <aside class="about-panel">
                    <h3>Dibuat untuk kebutuhan operasional</h3>
                    <ul class="about-list">
                        <li><span class="check">✓</span><span>Informasi kapal tersimpan terpusat di database.</span></li>
                        <li><span class="check">✓</span><span>Catatan equipment dan aktivitas mudah ditemukan.</span></li>
                        <li><span class="check">✓</span><span>Pengelolaan data praktis melalui dashboard.</span></li>
                    </ul>
                </aside>
            </div>
        </section>

        <section class="features" id="layanan">
            <div class="container">
                <div class="features-intro">
                    <p class="section-kicker">Layanan</p>
                    <h2 class="section-title">Semua yang dibutuhkan untuk mengelola data kapal.</h2>
                    <p class="section-copy">
                        Gunakan dashboard untuk mengelola informasi operasional secara ringkas dan konsisten.
                    </p>
                </div>
                <div class="feature-grid">
                    <article class="feature">
                        <div class="feature-icon">01</div>
                        <div>
                            <h3>Pencatatan Data Kapal</h3>
                            <p>Simpan nomor KIP dan equipment sebagai referensi operasional yang mudah diakses.</p>
                        </div>
                    </article>
                    <article class="feature">
                        <div class="feature-icon">02</div>
                        <div>
                            <h3>Catatan Aktivitas</h3>
                            <p>Tambahkan keterangan pekerjaan dan jam stop untuk melengkapi catatan setiap kapal.</p>
                        </div>
                    </article>
                    <article class="feature">
                        <div class="feature-icon">03</div>
                        <div>
                            <h3>Kelola Informasi</h3>
                            <p>Buat data baru, perbarui informasi, atau hapus catatan melalui dashboard.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
