<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Data Pengguna - Bobobox') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/pengguna.css') ?>">
</head>
<body>
    <header class="topbar">
        <a class="brand" href="<?= site_url('pengguna') ?>">
            <span class="brand-mark">B</span>
            <span>Bobobox <small>ADMIN</small></span>
        </a>
        <nav><a class="nav-link active" href="<?= site_url('pengguna') ?>">Pengguna</a></nav>
    </header>

    <main class="container">
        <?php if ($success = session()->getFlashdata('success')): ?>
            <div class="notice success" role="status"><?= esc($success) ?></div>
        <?php endif ?>

        <?php if ($errors = session()->getFlashdata('errors')): ?>
            <div class="notice error" role="alert">
                <strong>Periksa kembali data yang dimasukkan:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
        <?php endif ?>

        <?= $this->renderSection('content') ?>
    </main>
</body>
</html>
