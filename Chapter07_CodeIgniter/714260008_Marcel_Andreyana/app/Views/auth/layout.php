<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Akun Bobobox') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/auth.css') ?>">
</head>
<body>
    <header class="auth-header">
        <a class="auth-brand" href="<?= site_url('/') ?>">
            <span class="brand-mark">b.</span>
            <span>bobobox</span>
        </a>
        <a class="back-link" href="<?= site_url('/') ?>">Kembali ke beranda <span aria-hidden="true">↗</span></a>
    </header>

    <main class="auth-main">
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="auth-footer">© <?= date('Y') ?> Bobobox · Ruang untuk berhenti sejenak.</footer>
</body>
</html>
