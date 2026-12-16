<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Data Mahasiswa') ?> | Kelas 1A</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/mahasiswa.css') ?>">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="<?= site_url('/') ?>">
            <span class="brand-mark">1A</span>
            <span><strong>Kelas 1A</strong><small>Data Mahasiswa</small></span>
        </a>
        <div class="topbar-actions">
            <a class="back-home" href="<?= site_url('/') ?>">← Beranda</a>
            <span class="topbar-user"><?= esc(session()->get('user_name')) ?></span>
            <form action="<?= site_url('logout') ?>" method="post">
                <?= csrf_field() ?>
                <button class="logout-button" type="submit">Keluar</button>
            </form>
        </div>
    </header>

    <main class="page">
        <?= $this->renderSection('content') ?>
        <footer class="footer">Sistem Data Mahasiswa <span>·</span> Kelas 1A</footer>
    </main>
</body>
</html>
