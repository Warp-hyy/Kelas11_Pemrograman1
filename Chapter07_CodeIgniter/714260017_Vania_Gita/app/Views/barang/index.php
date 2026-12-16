<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Kelola data barang dan stok.">
    <title>Data Barang — Lintas</title>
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

    <main class="container records-main">
        <div class="records-heading">
            <div>
                <span class="eyebrow"><span class="eyebrow-dot"></span> Inventaris</span>
                <h1>Data barang</h1>
                <p>Kelola nama, stok, harga, dan kategori barang.</p>
            </div>
            <a class="button button-primary" href="<?= esc(site_url('barang/tambah')) ?>">Tambah barang <span aria-hidden="true">+</span></a>
        </div>

        <?php if (! empty($success)): ?>
            <div class="form-notice success-notice" role="status"><?= esc($success) ?></div>
        <?php endif; ?>

        <div class="records-summary">
            <div><span>Jenis barang</span><strong><?= esc((string) count($items)) ?></strong></div>
            <div><span>Total stok</span><strong><?= esc((string) $totalStock) ?></strong></div>
        </div>

        <div class="records-table-wrap">
            <table class="records-table">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Nama barang</th>
                        <th scope="col">Stok</th>
                        <th scope="col" class="actions-heading">Aksi</th>
                        <th scope="col">Harga</th>
                        <th scope="col">Kategori</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($items === []): ?>
                        <tr><td class="empty-records" colspan="6">Belum ada data barang. Tambahkan barang pertama untuk mulai mengelola stok.</td></tr>
                    <?php else: ?>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td class="record-id">#<?= esc((string) $item['id']) ?></td>
                                <td class="record-name"><?= esc($item['nama_barang']) ?></td>
                                <td><span class="stock-value"><?= esc((string) $item['stok']) ?></span></td>
                                <td class="record-actions">
                                    <a class="table-link" href="<?= esc(site_url('barang/' . $item['id'] . '/edit')) ?>">Ubah</a>
                                    <form action="<?= esc(site_url('barang/' . $item['id'] . '/hapus')) ?>" method="post" onsubmit="return confirm('Hapus barang ini?')">
                                        <?= csrf_field() ?>
                                        <button class="table-delete" type="submit">Hapus</button>
                                    </form>
                                </td>
                                <td class="record-price">Rp <?= esc(number_format((float) $item['harga'], 2, ',', '.')) ?></td>
                                <td class="record-category"><?= esc($item['kategori']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
