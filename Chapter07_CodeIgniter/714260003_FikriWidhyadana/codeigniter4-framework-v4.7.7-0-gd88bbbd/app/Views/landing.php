<?php
$success = session()->getFlashdata('success');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Portal akademik kelas 1A untuk mengelola data mahasiswa.">
    <title>Portal Akademik Kelas 1A</title>
    <style>
        :root { font-family: Inter, "Segoe UI", Arial, sans-serif; color: #172033; background: #f5f7fb; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; }
        .topbar { background: #102b50; color: #fff; }
        .nav, main, footer { width: min(1120px, calc(100% - 40px)); margin: 0 auto; }
        .nav { min-height: 76px; display: flex; align-items: center; justify-content: space-between; gap: 20px; }
        .brand { color: #fff; font-size: 15px; font-weight: 750; letter-spacing: .04em; text-decoration: none; }
        .nav-links { display: flex; align-items: center; gap: 12px; }
        .nav-links form { margin: 0; }
        .welcome { color: #d7e3f2; font-size: 14px; }
        .button { display: inline-flex; min-height: 42px; align-items: center; justify-content: center; padding: 0 17px; border: 1px solid transparent; border-radius: 8px; background: #1769d2; color: #fff; font: inherit; font-weight: 650; text-decoration: none; cursor: pointer; }
        .button:hover { background: #1056b1; }
        .button-light { border-color: #bac8d9; background: transparent; color: #fff; }
        .button-light:hover { background: rgb(255 255 255 / 10%); }
        .button-outline { border-color: #cbd5e1; background: #fff; color: #263b59; }
        .button-outline:hover { background: #f1f5f9; }
        main { padding: 54px 0 64px; }
        .notice { margin-bottom: 24px; padding: 14px 16px; border-radius: 8px; background: #e9f8ef; color: #17683a; }
        .hero { display: grid; grid-template-columns: minmax(0, 1.2fr) minmax(270px, .8fr); gap: 52px; align-items: center; padding: 44px 0 66px; }
        .eyebrow { color: #1769d2; font-size: 13px; font-weight: 750; letter-spacing: .12em; text-transform: uppercase; }
        h1 { max-width: 680px; margin: 16px 0; font-size: clamp(38px, 6vw, 62px); line-height: 1.06; letter-spacing: -.04em; }
        .lead { max-width: 590px; margin: 0; color: #53647d; font-size: 18px; line-height: 1.7; }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 28px; }
        .hero-card { padding: 30px; border: 1px solid #e0e8f2; border-radius: 18px; background: linear-gradient(150deg, #fff, #edf4ff); box-shadow: 0 18px 50px rgb(26 47 78 / 8%); }
        .hero-card .icon { display: grid; width: 52px; height: 52px; place-items: center; border-radius: 14px; background: #e0edff; color: #1769d2; font-size: 24px; }
        .hero-card h2 { margin: 22px 0 8px; font-size: 22px; }
        .hero-card p { margin: 0; color: #64748b; line-height: 1.65; }
        .features { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
        .feature { padding: 22px; border: 1px solid #e3e9f2; border-radius: 12px; background: #fff; }
        .feature h3 { margin: 0 0 8px; font-size: 16px; }
        .feature p { margin: 0; color: #64748b; font-size: 14px; line-height: 1.6; }
        footer { padding: 20px 0 28px; border-top: 1px solid #e3e9f2; color: #78869a; font-size: 13px; }
        @media (max-width: 760px) {
            .hero { grid-template-columns: 1fr; gap: 28px; padding: 36px 0 48px; }
            .features { grid-template-columns: 1fr; }
        }
        @media (max-width: 520px) {
            .nav { align-items: flex-start; flex-direction: column; padding: 18px 0; }
            .nav-links { flex-wrap: wrap; }
            .welcome { width: 100%; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <nav class="nav" aria-label="Navigasi utama">
            <a class="brand" href="<?= site_url('/') ?>">PORTAL AKADEMIK · KELAS 1A</a>
            <div class="nav-links">
                <?php if ($isLoggedIn): ?>
                    <span class="welcome">Halo, <?= esc($userName) ?></span>
                    <a class="button button-light" href="<?= site_url('mahasiswa') ?>">Data mahasiswa</a>
                    <form action="<?= site_url('logout') ?>" method="post">
                        <?= csrf_field() ?>
                        <button class="button button-light" type="submit">Keluar</button>
                    </form>
                <?php else: ?>
                    <a class="button button-light" href="<?= site_url('login') ?>">Masuk</a>
                    <a class="button" href="<?= site_url('register') ?>">Buat akun</a>
                <?php endif ?>
            </div>
        </nav>
    </header>
    <main>
        <?php if ($success): ?>
            <div class="notice" role="status"><?= esc($success) ?></div>
        <?php endif ?>
        <section class="hero">
            <div>
                <div class="eyebrow">Portal akademik kelas 1A</div>
                <h1>Kelola data mahasiswa dengan lebih mudah.</h1>
                <p class="lead">Satu tempat untuk melihat dan mengelola informasi mahasiswa kelas 1A dengan rapi dan praktis.</p>
                <div class="hero-actions">
                    <?php if ($isLoggedIn): ?>
                        <a class="button" href="<?= site_url('mahasiswa') ?>">Buka data mahasiswa</a>
                    <?php else: ?>
                        <a class="button" href="<?= site_url('register') ?>">Mulai sekarang</a>
                        <a class="button button-outline" href="<?= site_url('login') ?>">Saya sudah punya akun</a>
                    <?php endif ?>
                </div>
            </div>
            <aside class="hero-card">
                <div class="icon" aria-hidden="true">✦</div>
                <h2>Informasi terpusat</h2>
                <p>Data NIM, nama, kelas, program studi, keterangan, dan mata kuliah tersedia dalam satu daftar.</p>
            </aside>
        </section>
        <section class="features" aria-label="Fitur portal">
            <article class="feature">
                <h3>Data terorganisasi</h3>
                <p>Temukan informasi mahasiswa dalam tampilan yang jelas dan mudah dibaca.</p>
            </article>
            <article class="feature">
                <h3>Kelola dengan cepat</h3>
                <p>Tambah, perbarui, atau hapus data setelah masuk ke akun.</p>
            </article>
            <article class="feature">
                <h3>Akun pribadi</h3>
                <p>Masuk atau daftar untuk mengakses fitur pengelolaan data.</p>
            </article>
        </section>
    </main>
    <footer>© <?= date('Y') ?> Portal Akademik Kelas 1A</footer>
</body>
</html>
