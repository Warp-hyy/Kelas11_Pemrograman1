<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Lihat dan kelola data mahasiswa kelas 1A.">
    <title>Data Mahasiswa Kelas 1A</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/landing.css') ?>">
</head>
<body class="landing-site">
    <header class="landing-header">
        <a class="landing-brand" href="<?= site_url('/') ?>">
            <span class="landing-brand-mark">1A</span>
            <span><strong>Kelas 1A</strong><small>DATA MAHASISWA</small></span>
        </a>
        <nav class="landing-nav" aria-label="Navigasi utama">
            <a href="#ringkasan">Ringkasan</a>
            <?php if ($isLoggedIn): ?>
                <a class="landing-nav-cta" href="<?= site_url('mahasiswa') ?>">Data mahasiswa</a>
                <form action="<?= site_url('logout') ?>" method="post">
                    <?= csrf_field() ?>
                    <button class="landing-nav-logout" type="submit">Keluar</button>
                </form>
            <?php else: ?>
                <a class="landing-nav-login" href="<?= site_url('login') ?>">Masuk</a>
                <a class="landing-nav-cta" href="<?= site_url('register') ?>">Daftar akun</a>
            <?php endif ?>
        </nav>
    </header>

    <main>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="landing-flash"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif ?>
        <section class="landing-hero">
            <div class="landing-hero-copy">
                <p class="landing-eyebrow">PORTAL KELAS 1A</p>
                <h1>Data mahasiswa<br><span>kelas 1A</span></h1>
                <p class="landing-lead">Cari data mahasiswa atau perbarui catatan yang tersimpan.</p>
                <div class="landing-actions">
                    <a class="landing-button landing-button-primary" href="<?= site_url($isLoggedIn ? 'mahasiswa' : 'login') ?>"><?= $isLoggedIn ? 'Buka data mahasiswa' : 'Masuk' ?></a>
                    <a class="landing-button landing-button-secondary" href="<?= site_url($isLoggedIn ? 'mahasiswa' : 'register') ?>"><?= $isLoggedIn ? 'Kelola data' : 'Daftar akun' ?></a>
                </div>
            </div>

            <div class="landing-visual" aria-label="Pratinjau daftar mahasiswa kelas 1A">
                <div class="landing-dashboard-card">
                    <div class="landing-card-top">
                        <div>
                            <span class="landing-card-overline">DATA TERBARU</span>
                            <h2>Mahasiswa kelas 1A</h2>
                        </div>
                        <a class="landing-card-link" href="<?= site_url($isLoggedIn ? 'mahasiswa' : 'login') ?>"><?= $isLoggedIn ? 'Lihat daftar' : 'Masuk' ?></a>
                    </div>
                    <div class="landing-student-list">
                        <?php if (! $isLoggedIn): ?>
                            <div class="landing-private-preview">
                                <span>Masuk untuk melihat daftar mahasiswa.</span>
                            </div>
                        <?php elseif ($mahasiswas === []): ?>
                            <p class="landing-no-students">Belum ada data mahasiswa.</p>
                        <?php else: ?>
                            <?php foreach ($mahasiswas as $mahasiswa): ?>
                                <div class="landing-student">
                                    <span class="landing-avatar"><?= esc(mb_strtoupper(mb_substr($mahasiswa['nama_mahasiswa'], 0, 1))) ?></span>
                                    <span class="landing-student-name"><strong><?= esc($mahasiswa['nama_mahasiswa']) ?></strong><small>NIM <?= esc($mahasiswa['nim']) ?></small></span>
                                    <span class="landing-student-class"><?= esc($mahasiswa['kelas']) ?></span>
                                </div>
                            <?php endforeach ?>
                        <?php endif ?>
                    </div>
                </div>
            </div>
        </section>

        <section class="landing-summary" id="ringkasan" aria-labelledby="landing-summary-title">
            <h2 class="landing-summary-title" id="landing-summary-title">Ringkasan kelas</h2>
            <div class="landing-stats" aria-label="Ringkasan data akademik">
                <div class="landing-stat">
                    <div><strong><?= number_format($totalMahasiswa, 0, ',', '.') ?></strong><small>Mahasiswa terdaftar</small></div>
                </div>
                <div class="landing-stat">
                    <div><strong><?= number_format($totalAktif, 0, ',', '.') ?></strong><small>Mahasiswa aktif</small></div>
                </div>
                <div class="landing-stat">
                    <div><strong><?= number_format($totalKelas, 0, ',', '.') ?></strong><small>Kelas terdata</small></div>
                </div>
                <div class="landing-stat">
                    <div><strong><?= number_format($totalProdi, 0, ',', '.') ?></strong><small>Program studi</small></div>
                </div>
            </div>
        </section>

    </main>

    <footer class="landing-footer">
        <a class="landing-brand landing-footer-brand" href="<?= site_url('/') ?>">
            <span class="landing-brand-mark">1A</span>
            <span><strong>Kelas 1A</strong><small>DATA MAHASISWA</small></span>
        </a>
        <span>Portal data mahasiswa kelas 1A</span>
        <span>© <?= date('Y') ?></span>
    </footer>
</body>
</html>
