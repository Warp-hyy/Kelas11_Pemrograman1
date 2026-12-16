<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= esc($title) ?> di Lintas.">
    <title><?= esc($title) ?> — Lintas</title>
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

    <main class="container records-main form-page">
        <a class="back-link" href="<?= esc(site_url('barang')) ?>"><span aria-hidden="true">←</span> Kembali ke data barang</a>
        <div class="records-heading form-heading">
            <div>
                <span class="eyebrow"><span class="eyebrow-dot"></span> Inventaris</span>
                <h1><?= esc($title) ?></h1>
                <p>Isi nama, stok, harga, dan kategori barang.</p>
            </div>
        </div>

        <?php if ($errors !== []): ?>
            <div class="form-notice" role="alert">
                <?php foreach ($errors as $error): ?>
                    <p><?= esc($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form class="record-form" action="<?= esc($action) ?>" method="post">
            <?= csrf_field() ?>
            <label for="nama_barang">Nama barang</label>
            <input id="nama_barang" name="nama_barang" type="text" maxlength="60" value="<?= esc($item['nama_barang']) ?>" placeholder="Contoh: Kardus ukuran sedang" required>

            <label for="stok">Jumlah stok</label>
            <input id="stok" name="stok" type="number" min="0" step="1" value="<?= esc((string) $item['stok']) ?>" required>

            <label for="harga">Harga (Rp)</label>
            <input id="harga" name="harga" type="number" min="0" step="0.01" value="<?= esc((string) $item['harga']) ?>" required>

            <label for="kategori">Kategori</label>
            <input id="kategori" name="kategori" type="text" maxlength="100" value="<?= esc($item['kategori']) ?>" placeholder="Contoh: Perlengkapan" required>

            <div class="record-form-actions">
                <a class="button button-outline" href="<?= esc(site_url('barang')) ?>">Batal</a>
                <button class="button button-primary" type="submit">Simpan perubahan</button>
            </div>
        </form>
    </main>
</body>
</html>
