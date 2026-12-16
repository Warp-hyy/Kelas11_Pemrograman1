<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="SIAKAD membantu pengelolaan informasi akademik dan data mahasiswa dalam satu portal.">
    <title>SIAKAD | Portal Akademik</title>
    <style {csp-style-nonce}>
        :root { --ink: #173a35; --muted: #71817c; --paper: #f5f7f2; --white: #fff; --line: #e1e9e3; --green: #237b63; --green-dark: #155947; --lime: #d3e56b; }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { margin: 0; background: var(--paper); color: var(--ink); font-family: "Trebuchet MS", "Segoe UI", sans-serif; -webkit-font-smoothing: antialiased; }
        a { color: inherit; -webkit-tap-highlight-color: transparent; }
        .wrap { width: min(1120px, calc(100% - 48px)); margin: 0 auto; }
        .header { position: sticky; z-index: 5; top: 0; border-bottom: 1px solid rgba(225, 233, 227, .8); background: rgba(245, 247, 242, .94); backdrop-filter: blur(12px); }
        .nav { min-height: 76px; display: flex; align-items: center; justify-content: space-between; gap: 20px; }
        .brand { display: inline-flex; align-items: center; gap: 11px; text-decoration: none; }
        .brand-mark { width: 40px; height: 40px; display: grid; place-items: center; border-radius: 12px 12px 12px 3px; background: var(--ink); color: var(--lime); font: 700 20px Georgia, serif; }
        .brand-name { display: block; font: 22px Georgia, serif; letter-spacing: -.4px; }
        .brand-caption { display: block; margin-top: 3px; color: var(--muted); font-size: 9px; letter-spacing: 1px; text-transform: uppercase; }
        .nav-links { display: flex; align-items: center; gap: 27px; }
        .nav-links > a:not(.button) { color: #52665d; font-size: 12px; text-decoration: none; }
        .nav-links > a:not(.button):hover { color: var(--green); }
        .button { min-height: 43px; display: inline-flex; align-items: center; justify-content: center; gap: 9px; padding: 0 17px; border: 1px solid transparent; border-radius: 5px; background: var(--green); color: #fff; font-size: 12px; font-weight: 700; text-decoration: none; transition: background .16s ease, transform .16s ease; }
        .button:hover { transform: translateY(-1px); background: var(--green-dark); }
        .button.light { background: #fff; color: var(--ink); border-color: var(--line); }
        .button.light:hover { background: #f0f5ec; }
        .hero { position: relative; overflow: hidden; padding: clamp(68px, 10vw, 122px) 0 92px; }
        .hero::after { position: absolute; z-index: -1; top: -110px; right: -80px; width: 580px; height: 580px; border: 1px solid #dfe9d5; border-radius: 50%; box-shadow: 0 0 0 42px rgba(223, 233, 213, .24), 0 0 0 92px rgba(223, 233, 213, .16); content: ""; }
        .hero-grid { display: grid; grid-template-columns: minmax(0, 1.1fr) minmax(300px, .75fr); align-items: center; gap: clamp(38px, 8vw, 100px); }
        .eyebrow { display: inline-flex; align-items: center; gap: 9px; margin: 0 0 19px; color: var(--green-dark); font-size: 10px; font-weight: 700; letter-spacing: 1.4px; text-transform: uppercase; }
        .eyebrow::before { width: 24px; height: 2px; background: var(--green); content: ""; }
        h1, h2, h3, p { margin-top: 0; }
        h1 { max-width: 650px; margin-bottom: 18px; font: 400 clamp(44px, 6vw, 72px)/1.03 Georgia, serif; letter-spacing: -2px; }
        h1 span { color: var(--green); font-style: italic; }
        .hero-copy { max-width: 510px; margin-bottom: 27px; color: #687a72; font-size: 14px; line-height: 1.8; }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 10px; }
        .hero-note { display: flex; align-items: center; gap: 9px; margin-top: 25px; color: var(--muted); font-size: 10px; }
        .note-dot { width: 7px; height: 7px; border-radius: 50%; background: #62a77b; box-shadow: 0 0 0 4px #e3efe2; }
        .preview { position: relative; min-height: 364px; padding: 25px; border: 1px solid #dce6db; border-radius: 13px; background: rgba(255,255,255,.82); box-shadow: 0 28px 80px rgba(27, 62, 49, .11); transform: rotate(1.3deg); }
        .preview::before { position: absolute; z-index: -1; inset: 20px -20px -20px 20px; border: 1px solid #e3eadc; border-radius: 13px; content: ""; }
        .preview-top { display: flex; align-items: center; justify-content: space-between; padding-bottom: 19px; border-bottom: 1px solid var(--line); }
        .preview-title { font: 18px Georgia, serif; }
        .preview-pill { padding: 7px 9px; border-radius: 20px; background: #edf4e2; color: #536d36; font-size: 9px; font-weight: 700; }
        .preview-welcome { margin: 20px 0 16px; padding: 19px; border-radius: 8px; background: var(--ink); color: white; }
        .preview-welcome small { color: var(--lime); font-size: 9px; letter-spacing: 1px; text-transform: uppercase; }
        .preview-welcome strong { display: block; margin-top: 10px; font: 21px Georgia, serif; }
        .preview-welcome p { margin: 7px 0 0; color: #c4d4cb; font-size: 10px; }
        .preview-stats { display: grid; grid-template-columns: repeat(2, 1fr); gap: 11px; }
        .preview-stat { padding: 14px; border: 1px solid var(--line); border-radius: 7px; }
        .preview-stat small { color: var(--muted); font-size: 9px; }
        .preview-stat strong { display: block; margin-top: 7px; font: 21px Georgia, serif; }
        .preview-list { margin-top: 12px; padding: 13px 14px; border: 1px solid var(--line); border-radius: 7px; }
        .preview-list span { display: block; height: 6px; margin: 6px 0; border-radius: 5px; background: #edf1ed; }
        .preview-list span:nth-child(1) { width: 58%; background: #dfead7; }
        .preview-list span:nth-child(2) { width: 83%; }
        .preview-list span:nth-child(3) { width: 70%; }
        .features { padding: 78px 0 84px; background: #fff; border-top: 1px solid var(--line); }
        .section-intro { max-width: 560px; margin-bottom: 34px; }
        .section-intro .eyebrow { margin-bottom: 12px; }
        h2 { margin-bottom: 10px; font: 400 clamp(30px, 4vw, 42px)/1.14 Georgia, serif; letter-spacing: -.7px; }
        .section-intro p { margin-bottom: 0; color: var(--muted); font-size: 13px; line-height: 1.7; }
        .feature-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; }
        .feature { min-height: 205px; padding: 23px; border: 1px solid var(--line); border-radius: 8px; background: #fff; }
        .feature-icon { width: 42px; height: 42px; display: grid; place-items: center; margin-bottom: 21px; border-radius: 7px; background: #edf4e2; color: var(--green-dark); font: 20px Georgia, serif; }
        .feature h3 { margin-bottom: 8px; font: 18px Georgia, serif; }
        .feature p { margin-bottom: 0; color: var(--muted); font-size: 11px; line-height: 1.7; }
        .cta { padding: 66px 0; }
        .cta-card { display: flex; align-items: center; justify-content: space-between; gap: 25px; padding: 36px clamp(24px, 5vw, 54px); border-radius: 10px; background: var(--ink); color: #fff; }
        .cta-card h2 { margin-bottom: 7px; font-size: clamp(26px, 3.5vw, 36px); }
        .cta-card p { margin-bottom: 0; color: #b7c9bf; font-size: 12px; }
        .cta-card .button { flex: 0 0 auto; background: var(--lime); color: var(--ink); }
        .cta-card .button:hover { background: #e2ee98; }
        .footer { padding: 22px 0; border-top: 1px solid var(--line); color: var(--muted); font-size: 10px; }
        .footer-inner { display: flex; justify-content: space-between; gap: 20px; }
        .footer a { color: var(--green-dark); font-weight: 700; text-decoration: none; }
        @media (max-width: 760px) {
            .wrap { width: min(100% - 32px, 560px); }
            .nav { min-height: 66px; }
            .nav-links { gap: 12px; }
            .nav-links > a:not(.button) { display: none; }
            .nav-links .button { min-height: 39px; padding-inline: 13px; }
            .hero { padding: 68px 0 72px; }
            .hero-grid { grid-template-columns: 1fr; gap: 38px; }
            h1 { max-width: 530px; }
            .preview { width: min(100%, 430px); min-height: 0; margin: 0 auto; }
            .features { padding: 60px 0; }
            .feature-grid { grid-template-columns: 1fr; }
            .feature { min-height: 0; }
            .feature-icon { margin-bottom: 15px; }
            .cta-card { align-items: flex-start; flex-direction: column; }
        }
        @media (prefers-reduced-motion: reduce) { html { scroll-behavior: auto; } *, *::before, *::after { transition-duration: .01ms !important; } }
    </style>
</head>
<body>
<header class="header">
    <nav class="nav wrap" aria-label="Navigasi utama">
        <a class="brand" href="<?= esc(site_url(), 'attr') ?>" aria-label="SIAKAD beranda">
            <span class="brand-mark" aria-hidden="true">S</span>
            <span><span class="brand-name">SIAKAD</span><span class="brand-caption">Portal akademik</span></span>
        </a>
        <div class="nav-links">
            <a href="#fitur">Fitur</a>
            <a href="#tentang">Tentang</a>
            <a class="button" href="<?= esc(site_url('login'), 'attr') ?>">Masuk <span aria-hidden="true">→</span></a>
        </div>
    </nav>
</header>
<main>
    <section class="hero">
        <div class="hero-grid wrap">
            <div>
                <p class="eyebrow">Sistem informasi akademik</p>
                <h1>Urus akademik, <span>lebih terarah.</span></h1>
                <p class="hero-copy">Satu portal untuk mengelola data mahasiswa dan kebutuhan administrasi akademik dengan lebih ringkas, jelas, dan mudah diakses.</p>
                <div class="hero-actions">
                    <a class="button" href="<?= esc(site_url('login'), 'attr') ?>">Masuk ke portal <span aria-hidden="true">→</span></a>
                    <a class="button light" href="#fitur">Kenali fitur</a>
                </div>
                <div class="hero-note"><span class="note-dot" aria-hidden="true"></span>Akses terpusat untuk pengelolaan akademik kampus</div>
            </div>
            <div class="preview" aria-label="Ilustrasi ringkasan dashboard SIAKAD">
                <div class="preview-top"><span class="preview-title">Ringkasan akademik</span><span class="preview-pill">PORTAL SIAKAD</span></div>
                <div class="preview-welcome"><small>Informasi akademik</small><strong>Semua data dalam satu ruang.</strong><p>Ringkasan dan akses cepat untuk kebutuhan kampus.</p></div>
                <div class="preview-stats">
                    <div class="preview-stat"><small>Data mahasiswa</small><strong>Terpusat</strong></div>
                    <div class="preview-stat"><small>Akses layanan</small><strong>Praktis</strong></div>
                </div>
                <div class="preview-list" aria-hidden="true"><span></span><span></span><span></span></div>
            </div>
        </div>
    </section>
    <section class="features" id="fitur">
        <div class="wrap">
            <div class="section-intro">
                <p class="eyebrow">Dirancang untuk kebutuhan kampus</p>
                <h2>Informasi akademik lebih mudah dikelola.</h2>
                <p>Temukan akses utama pengelolaan akademik dalam antarmuka yang sederhana dan mudah dipahami.</p>
            </div>
            <div class="feature-grid">
                <article class="feature">
                    <div class="feature-icon" aria-hidden="true">▤</div>
                    <h3>Data mahasiswa</h3>
                    <p>Lihat, cari, tambah, dan perbarui informasi mahasiswa melalui satu daftar terpusat.</p>
                </article>
                <article class="feature">
                    <div class="feature-icon" aria-hidden="true">⌂</div>
                    <h3>Ringkasan dashboard</h3>
                    <p>Pantau ringkasan data dan temukan pintasan menuju pengelolaan akademik.</p>
                </article>
                <article class="feature">
                    <div class="feature-icon" aria-hidden="true">♙</div>
                    <h3>Akses sesuai peran</h3>
                    <p>Halaman administrasi pengguna tersedia bagi admin yang berwenang.</p>
                </article>
            </div>
        </div>
    </section>
    <section class="cta" id="tentang">
        <div class="cta-card wrap">
            <div><h2>Siap melanjutkan aktivitas akademik?</h2><p>Masuk untuk membuka dashboard dan layanan SIAKAD.</p></div>
            <a class="button" href="<?= esc(site_url('login'), 'attr') ?>">Masuk sekarang <span aria-hidden="true">→</span></a>
        </div>
    </section>
</main>
<footer class="footer">
    <div class="footer-inner wrap"><span>SIAKAD · Sistem informasi akademik</span><a href="<?= esc(site_url('login'), 'attr') ?>">Masuk ke akun</a></div>
</footer>
</body>
</html>
