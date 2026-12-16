<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SIAKAD Kelas 1A membantu mengelola data mahasiswa dan informasi akademik dalam satu dashboard.">
    <title>SIAKAD Kelas 1A - Sistem Informasi Akademik</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #172033;
            --muted: #64748b;
            --blue: #315ee8;
            --blue-dark: #244bc4;
            --line: #e5eaf2;
            --surface: #fff;
            --page: #f7f9fd;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { margin: 0; background: var(--page); color: var(--ink); font-family: Arial, sans-serif; }
        a { color: inherit; }
        .container { width: min(1120px, calc(100% - 40px)); margin: 0 auto; }
        .topbar { position: sticky; top: 0; z-index: 2; background: rgba(255,255,255,.94); border-bottom: 1px solid var(--line); backdrop-filter: blur(12px); }
        .topbar-inner { min-height: 72px; display: flex; align-items: center; justify-content: space-between; gap: 20px; }
        .brand { display: flex; align-items: center; gap: 11px; color: var(--ink); font-size: 17px; font-weight: 800; text-decoration: none; }
        .brand-mark { display: grid; width: 38px; height: 38px; place-items: center; border-radius: 12px; background: var(--blue); color: #fff; font-size: 15px; }
        nav { display: flex; align-items: center; gap: 24px; }
        nav a { color: var(--muted); font-size: 14px; font-weight: 700; text-decoration: none; }
        nav a:hover { color: var(--blue); }
        nav .nav-cta { padding: 11px 16px; border-radius: 9px; background: var(--blue); color: #fff; }
        nav .nav-cta:hover { background: var(--blue-dark); color: #fff; }
        .hero { overflow: hidden; padding: 74px 0 64px; background: radial-gradient(ellipse at 80% 10%, #e4ebff 0, transparent 38%), linear-gradient(180deg, #fff 0%, #f7f9fd 100%); }
        .hero-grid { display: grid; grid-template-columns: 1.05fr .95fr; align-items: center; gap: 56px; }
        .eyebrow { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 20px; color: var(--blue); font-size: 12px; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
        .eyebrow::before { width: 22px; height: 2px; background: currentColor; content: ""; }
        h1 { max-width: 610px; margin: 0; font-size: clamp(38px, 5vw, 58px); letter-spacing: -.045em; line-height: 1.08; }
        h1 span { color: var(--blue); }
        .hero-copy { max-width: 520px; margin: 20px 0 28px; color: var(--muted); font-size: 17px; line-height: 1.75; }
        .actions { display: flex; align-items: center; flex-wrap: wrap; gap: 12px; }
        .button { display: inline-flex; min-height: 46px; align-items: center; justify-content: center; padding: 0 18px; border: 1px solid transparent; border-radius: 10px; background: var(--blue); color: #fff; font-size: 14px; font-weight: 800; text-decoration: none; transition: background .2s, transform .2s; }
        .button:hover { transform: translateY(-2px); background: var(--blue-dark); }
        .button.secondary { border-color: var(--line); background: #fff; color: var(--ink); }
        .button.secondary:hover { border-color: #cbd5e1; background: #f8fafc; }
        .preview-wrap { position: relative; padding: 20px; }
        .preview-wrap::before { position: absolute; inset: 4% 2% 2% 12%; z-index: 0; border-radius: 28px; background: #dfe7ff; content: ""; transform: rotate(4deg); }
        .preview { position: relative; z-index: 1; padding: 23px; border: 1px solid #e8edf5; border-radius: 18px; background: var(--surface); box-shadow: 0 24px 70px rgba(30, 55, 110, .14); }
        .preview-head { display: flex; justify-content: space-between; align-items: center; padding-bottom: 18px; border-bottom: 1px solid var(--line); }
        .preview-head strong { font-size: 15px; }
        .status { padding: 6px 9px; border-radius: 20px; background: #e8f8ef; color: #16834a; font-size: 11px; font-weight: 800; }
        .preview-stats { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; padding: 18px 0; }
        .preview-stat { padding: 14px; border: 1px solid var(--line); border-radius: 12px; }
        .preview-stat span { display: block; color: var(--muted); font-size: 12px; }
        .preview-stat strong { display: block; margin-top: 7px; color: var(--ink); font-size: 25px; }
        .preview-label { margin: 4px 0 10px; font-size: 13px; font-weight: 800; }
        .student-row { display: grid; grid-template-columns: 34px 1fr auto; align-items: center; gap: 10px; padding: 11px 0; border-top: 1px solid #f0f2f7; }
        .avatar { display: grid; width: 32px; height: 32px; place-items: center; border-radius: 10px; background: #edf2ff; color: var(--blue); font-size: 11px; font-weight: 800; }
        .student-name { font-size: 12px; font-weight: 800; }
        .student-id { margin-top: 3px; color: var(--muted); font-size: 10px; }
        .class-tag { color: #64748b; font-size: 10px; }
        .trust { padding: 24px 0; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); background: #fff; }
        .trust-inner { display: flex; align-items: center; justify-content: space-between; gap: 18px; }
        .trust-label { color: var(--muted); font-size: 13px; }
        .trust-item { color: #40506b; font-size: 13px; font-weight: 800; }
        section.content { padding: 76px 0; }
        .section-heading { max-width: 600px; margin: 0 auto 34px; text-align: center; }
        .section-heading h2 { margin: 0 0 12px; font-size: clamp(27px, 3.5vw, 38px); letter-spacing: -.03em; }
        .section-heading p { margin: 0; color: var(--muted); line-height: 1.7; }
        .feature-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .feature { padding: 24px; border: 1px solid var(--line); border-radius: 15px; background: #fff; }
        .feature-icon { display: grid; width: 42px; height: 42px; place-items: center; margin-bottom: 18px; border-radius: 12px; background: #edf2ff; color: var(--blue); font-size: 17px; font-weight: 800; }
        .feature h3 { margin: 0 0 9px; font-size: 16px; }
        .feature p { margin: 0; color: var(--muted); font-size: 14px; line-height: 1.7; }
        .cta { display: flex; align-items: center; justify-content: space-between; gap: 24px; padding: 32px; border-radius: 18px; background: var(--ink); color: #fff; }
        .cta h2 { margin: 0 0 8px; font-size: 24px; }
        .cta p { margin: 0; color: #c3ccdc; line-height: 1.6; }
        .cta .button { flex: 0 0 auto; background: #fff; color: var(--blue); }
        footer { padding: 24px 0; border-top: 1px solid var(--line); background: #fff; color: var(--muted); font-size: 12px; }
        .footer-inner { display: flex; justify-content: space-between; gap: 16px; }
        @media (max-width: 800px) {
            .hero { padding: 52px 0; }
            .hero-grid { grid-template-columns: 1fr; gap: 30px; }
            .preview-wrap { max-width: 560px; width: 100%; margin: 0 auto; }
            .trust-inner { justify-content: center; flex-wrap: wrap; }
            .trust-label { width: 100%; text-align: center; }
            .feature-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 560px) {
            .container { width: min(100% - 28px, 1120px); }
            .topbar-inner { min-height: 64px; }
            .brand { font-size: 14px; }
            nav { gap: 12px; }
            nav a { font-size: 12px; }
            nav .nav-cta { padding: 9px 10px; }
            .hero-copy { font-size: 15px; }
            .preview-wrap { padding: 10px; }
            .preview { padding: 17px; }
            section.content { padding: 56px 0; }
            .cta, .footer-inner { align-items: flex-start; flex-direction: column; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="container topbar-inner">
            <a class="brand" href="/" aria-label="SIAKAD Kelas 1A, beranda">
                <span class="brand-mark">1A</span>
                <span>SIAKAD Kelas 1A</span>
            </a>
            <nav aria-label="Navigasi utama">
                <a href="#fitur">Fitur</a>
                <a href="#tentang">Tentang</a>
                <a href="/login">Login</a>
                <a class="nav-cta" href="/dashboard">Buka Dashboard</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container hero-grid">
                <div>
                    <div class="eyebrow">Sistem Informasi Akademik</div>
                    <h1>Kelola data akademik <span>lebih mudah.</span></h1>
                    <p class="hero-copy">Satu tempat untuk melihat dan mengelola data mahasiswa kelas 1A. Praktis, rapi, dan langsung terhubung ke database akademik.</p>
                    <div class="actions">
                        <a class="button" href="/dashboard">Mulai Kelola Data <span aria-hidden="true">&nbsp;→</span></a>
                        <a class="button secondary" href="#fitur">Lihat Fitur</a>
                    </div>
                </div>
                <div class="preview-wrap" aria-label="Pratinjau dashboard akademik">
                    <div class="preview">
                        <div class="preview-head">
                            <strong>Ringkasan Kelas 1A</strong>
                            <span class="status">Database aktif</span>
                        </div>
                        <div class="preview-stats">
                            <div class="preview-stat">
                                <span>Total data mahasiswa</span>
                                <strong><?= esc((string) $totalRecords) ?></strong>
                            </div>
                            <div class="preview-stat">
                                <span>Mata kuliah tercatat</span>
                                <strong><?= esc((string) $totalCourses) ?></strong>
                            </div>
                        </div>
                        <div class="preview-label">Semua data terpusat</div>
                        <div class="student-row">
                            <span class="avatar">N</span>
                            <span><span class="student-name">Data mahasiswa</span><span class="student-id">NIM, nama, kelas, dan prodi</span></span>
                            <span class="class-tag">Kelas 1A</span>
                        </div>
                        <div class="student-row">
                            <span class="avatar">M</span>
                            <span><span class="student-name">Data mata kuliah</span><span class="student-id">Keterangan dan ID mata kuliah</span></span>
                            <span class="class-tag">Akademik</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="trust" aria-label="Informasi aplikasi">
            <div class="container trust-inner">
                <span class="trust-label">Dibuat untuk pengelolaan akademik kelas 1A</span>
                <span class="trust-item">Terhubung ke database</span>
                <span class="trust-item">Akses data lebih praktis</span>
                <span class="trust-item">Pengelolaan terpusat</span>
            </div>
        </section>

        <section class="content" id="fitur">
            <div class="container">
                <div class="section-heading">
                    <div class="eyebrow">Fitur utama</div>
                    <h2>Semua yang dibutuhkan, dalam satu dashboard</h2>
                    <p>Kelola data akademik dengan alur yang sederhana tanpa perlu berpindah-pindah halaman.</p>
                </div>
                <div class="feature-grid">
                    <article class="feature">
                        <div class="feature-icon" aria-hidden="true">01</div>
                        <h3>Data terorganisasi</h3>
                        <p>Lihat informasi NIM, nama, kelas, program studi, keterangan, dan mata kuliah dalam satu tabel.</p>
                    </article>
                    <article class="feature">
                        <div class="feature-icon" aria-hidden="true">02</div>
                        <h3>Pencarian cepat</h3>
                        <p>Temukan data berdasarkan NIM, nama, kelas, program studi, atau informasi mata kuliah.</p>
                    </article>
                    <article class="feature">
                        <div class="feature-icon" aria-hidden="true">03</div>
                        <h3>Kelola dengan mudah</h3>
                        <p>Tambah, perbarui, dan hapus data langsung melalui antarmuka dashboard.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="content" id="tentang" style="padding-top: 0">
            <div class="container">
                <div class="cta">
                    <div>
                        <h2>Siap mengelola data kelas?</h2>
                        <p>Buka dashboard untuk melihat dan memperbarui data yang tersimpan.</p>
                    </div>
                    <a class="button" href="/dashboard">Buka Dashboard <span aria-hidden="true">&nbsp;→</span></a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container footer-inner">
            <span>SIAKAD Kelas 1A</span>
            <span>Sistem Informasi Akademik</span>
        </div>
    </footer>
</body>
</html>
