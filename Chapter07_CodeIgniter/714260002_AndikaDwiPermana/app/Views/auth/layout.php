<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle ?? 'Akun') ?> | Akademik Kelas 1A</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/mahasiswa.css') ?>">
</head>
<body class="auth-site">
    <header class="auth-header">
        <a class="landing-brand" href="<?= site_url('/') ?>">
            <span class="landing-brand-mark">1A</span>
            <span><strong>Kelas 1A</strong><small>DATA MAHASISWA</small></span>
        </a>
        <a class="auth-back" href="<?= site_url('/') ?>">← Kembali ke beranda</a>
    </header>

    <main class="auth-shell">
        <section class="auth-intro">
            <p class="landing-section-label">DATA MAHASISWA KELAS 1A</p>
            <h1>Masuk untuk<br>mengelola data.</h1>
            <p>Gunakan akun Anda untuk melihat dan memperbarui daftar mahasiswa kelas 1A.</p>
            <div class="auth-intro-card">
                <span class="auth-intro-icon">✓</span>
                <span><strong>Akses dengan akun</strong><small>Daftar mahasiswa hanya tersedia setelah masuk.</small></span>
            </div>
            <a class="auth-back auth-back-desktop" href="<?= site_url('/') ?>">← Kembali ke beranda</a>
        </section>

        <section class="auth-card">
            <?= $this->renderSection('content') ?>
        </section>
    </main>

    <footer class="auth-footer">© <?= date('Y') ?> Portal Akademik Kelas 1A</footer>
</body>
</html>
