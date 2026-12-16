<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Barang - LogiTrack</title>
    <style>
        :root {
            --primary:#2563eb;
            --primary-dark:#1d4ed8;
            --navy:#0f172a;
            --muted:#64748b;
            --line:#e2e8f0;
            --danger:#dc2626;
            --success:#16a34a;
        }
        * { box-sizing:border-box; }
        body { margin:0; background:#f1f5f9; color:var(--navy); font-family:Arial,sans-serif; }
        header { background:var(--navy); color:#fff; padding:22px 0; box-shadow:0 4px 14px rgba(15,23,42,.18); }
        .wrap { max-width:1180px; margin:auto; padding:0 24px; }
        header .wrap { display:flex; align-items:center; justify-content:space-between; gap:24px; }
        .header-actions { display:flex; align-items:center; gap:10px; }
        .brand { display:flex; align-items:center; gap:13px; }
        .brand-mark { display:grid; place-items:center; width:42px; height:42px; border-radius:11px; background:#2563eb; font-size:20px; font-weight:800; }
        header h1 { margin:0; font-size:25px; letter-spacing:.2px; }
        header p { margin:4px 0 0; color:#94a3b8; font-size:14px; }
        .card { background:#fff; border:1px solid var(--line); border-radius:16px; box-shadow:0 10px 30px rgba(15,23,42,.07); margin-top:28px; overflow:hidden; }
        .toolbar { display:flex; gap:16px; justify-content:space-between; align-items:center; padding:20px; border-bottom:1px solid var(--line); background:#fbfdff; }
        form.search { display:flex; gap:9px; flex:1; max-width:560px; }
        input { width:100%; padding:11px 13px; border:1px solid #cbd5e1; border-radius:9px; font:inherit; background:#fff; }
        input:focus { outline:3px solid #bfdbfe; border-color:var(--primary); }
        .btn { display:inline-flex; align-items:center; justify-content:center; padding:11px 16px; border:0; border-radius:9px; background:var(--primary); color:#fff; text-decoration:none; font-weight:700; cursor:pointer; transition:background .15s ease,transform .15s ease; }
        .btn:hover { background:var(--primary-dark); transform:translateY(-1px); }
        .btn.secondary { background:#e2e8f0; color:#334155; }
        .btn.secondary:hover { background:#cbd5e1; }
        .btn.danger { background:var(--danger); }
        .btn.danger:hover { background:#b91c1c; }
        .btn.small { padding:7px 11px; font-size:13px; }
        .count { display:inline-flex; align-items:center; gap:7px; color:#475569; font-size:14px; white-space:nowrap; }
        .count strong { color:var(--navy); }
        .alert { padding:13px 16px; border-radius:9px; margin:20px 0 0; background:#dcfce7; color:#166534; border:1px solid #bbf7d0; }
        table { width:100%; border-collapse:collapse; }
        th, td { padding:14px 16px; text-align:left; border-bottom:1px solid var(--line); }
        th { background:#f8fafc; color:#475569; font-size:12px; text-transform:uppercase; letter-spacing:.04em; }
        td { font-size:14px; }
        tbody tr:hover { background:#f8fafc; }
        tbody tr:last-child td { border-bottom:0; }
        .actions { display:flex; gap:7px; }
        .empty { padding:48px 20px; text-align:center; color:var(--muted); }
        .price { white-space:nowrap; font-weight:700; }
        @media (max-width:760px) {
            header .wrap { align-items:flex-start; flex-direction:column; }
            .header-actions { width:100%; flex-direction:column; }
            .header-actions .btn { width:100%; }
            .toolbar { flex-direction:column; }
            form.search { max-width:none; }
            form.search input { min-width:0; }
            .count { align-self:flex-start; }
            .table-scroll { overflow-x:auto; }
            table { min-width:850px; }
        }
    </style>
</head>
<body>
<header>
    <div class="wrap">
        <div class="brand">
            <div class="brand-mark" aria-hidden="true">L</div>
            <div><h1>LogiTrack</h1><p>Manajemen data barang</p></div>
        </div>
        <div class="header-actions">
            <a class="btn secondary" href="<?= site_url('/') ?>">Kembali ke Landing Page</a>
            <a class="btn" href="<?= site_url('barang/new') ?>">+ Tambah Barang</a>
        </div>
    </div>
</header>
<main class="wrap">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif ?>
    <section class="card">
        <div class="toolbar">
            <form class="search" method="get" action="<?= site_url('barang') ?>">
                <input name="q" value="<?= esc($keyword) ?>" placeholder="Cari kode, nama, atau kategori...">
                <button class="btn secondary" type="submit">Cari</button>
            </form>
            <span class="count"><strong><?= count($barang) ?></strong> barang</span>
        </div>
        <div class="table-scroll">
            <table>
                <thead><tr><th>Kode</th><th>Nama Barang</th><th>Kategori</th><th>Stok</th><th>Harga</th><th>Aksi</th></tr></thead>
                <tbody>
                <?php foreach ($barang as $item): ?>
                    <tr>
                        <td><strong><?= esc($item['kode']) ?></strong></td>
                        <td><?= esc($item['nama']) ?></td>
                        <td><?= esc($item['kategori']) ?></td>
                        <td><?= esc($item['stok']) ?> <?= esc($item['satuan']) ?></td>
                        <td class="price">Rp <?= number_format((float) $item['harga'], 0, ',', '.') ?></td>
                        <td>
                            <div class="actions">
                                <a class="btn small" href="<?= site_url('barang/' . $item['id'] . '/edit') ?>">Edit</a>
                                <form method="post" action="<?= site_url('barang/' . $item['id'] . '/delete') ?>" onsubmit="return confirm('Hapus barang ini?')">
                                    <?= csrf_field() ?>
                                    <button class="btn danger small" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach ?>
                <?php if ($barang === []): ?>
                    <tr><td colspan="6" class="empty">Belum ada data barang.</td></tr>
                <?php endif ?>
                </tbody>
            </table>
        </div>
    </section>
</main>
</body>
</html>
