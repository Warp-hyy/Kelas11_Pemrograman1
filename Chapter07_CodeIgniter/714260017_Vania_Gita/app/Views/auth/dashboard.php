<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Halaman akun Lintas.">
    <title>Dashboard — Lintas</title>
    <link rel="stylesheet" href="<?= esc(base_url('assets/css/site.css')) ?>">
</head>
<body class="dashboard-page">
    <header class="site-header">
        <nav class="nav container" aria-label="Navigasi akun">
            <a class="brand" href="<?= esc(site_url('dashboard')) ?>">
                <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><path d="M4 10.5 16 4l12 6.5v11L16 28 4 21.5v-11Z" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/><path d="m10 13.5 6 3.2 6-3.2M16 17v7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                <span>lintas<span class="brand-dot">.</span></span>
            </a>
            <?= $this->include('partials/app_nav_links') ?>
        </nav>
    </header>
    <main class="container dashboard-main">
        <span class="eyebrow"><span class="eyebrow-dot"></span> Akun aktif</span>
        <h1>Selamat datang, <?= esc($user['name']) ?>.</h1>
        <p>Anda berhasil masuk ke Lintas dengan akun <strong><?= esc($user['email']) ?></strong>.</p>
        <div class="dashboard-note">
            <h2>Data barang</h2>
            <p>Kelola nama barang dan jumlah stok di gudang.</p>
            <a class="button button-primary" href="<?= esc(site_url('barang')) ?>">Buka data barang <span aria-hidden="true">→</span></a>
        </div>
    </main>
</body>
</html>
