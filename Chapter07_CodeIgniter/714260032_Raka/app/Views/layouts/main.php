<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="TAMIH - Monitoring operasional dan peralatan kapal">
    <title><?= esc($title ?? 'TAMIH') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/site.css') ?>">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="<?= site_url('/') ?>" aria-label="TAMIH Beranda">
            <span class="brand-mark">T</span>
            <span>TAMIH</span>
        </a>
        <nav class="site-nav" aria-label="Navigasi utama">
            <a href="<?= site_url('/') ?>">Beranda</a>
            <?php if (session()->has('user_id')): ?>
                <a href="<?= site_url('dashboard') ?>">Dashboard</a>
                <form action="<?= site_url('logout') ?>" method="post">
                    <?= csrf_field() ?>
                    <button class="nav-logout" type="submit">Keluar</button>
                </form>
            <?php else: ?>
                <a class="nav-login" href="<?= site_url('login') ?>">Masuk</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>
        <?php if ($error = session()->getFlashdata('error')): ?>
            <div class="flash flash-error" role="alert"><?= esc($error) ?></div>
        <?php endif; ?>
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="site-footer">
        <span>&copy; <?= date('Y') ?> TAMIH</span>
        <span>Monitoring operasional kapal</span>
    </footer>
</body>
</html>
