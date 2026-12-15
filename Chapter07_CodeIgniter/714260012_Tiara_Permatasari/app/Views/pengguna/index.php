<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Pengguna - Bobobox</title>
    <style>
        :root { --navy:#16233b; --orange:#ef7d32; --cream:#f7f8fa; --border:#e5e7eb; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:Inter,Segoe UI,sans-serif; background:var(--cream); color:#1f2937; }
        .shell { max-width:1180px; margin:32px auto; padding:0 20px; }
        .topbar { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; }
        h1 { margin:0; color:var(--navy); font-size:28px; }
        .toolbar { display:flex; gap:12px; align-items:center; }
        .search { display:flex; gap:8px; }
        input, select { width:100%; padding:11px 12px; border:1px solid var(--border); border-radius:8px; background:white; }
        .search input { width:260px; }
        .btn { border:0; border-radius:8px; padding:11px 16px; text-decoration:none; cursor:pointer; font-weight:700; display:inline-flex; justify-content:center; align-items:center; }
        .btn-primary { background:var(--orange); color:white; }
        .btn-secondary { background:#edf1f5; color:var(--navy); }
        .btn-danger { background:#fee2e2; color:#b91c1c; }
        .card { background:white; border:1px solid var(--border); border-radius:14px; overflow:hidden; box-shadow:0 8px 24px rgba(22,35,59,.05); }
        table { width:100%; border-collapse:collapse; }
        th, td { padding:14px 16px; text-align:left; border-bottom:1px solid var(--border); }
        th { background:#fafbfc; color:#64748b; font-size:12px; text-transform:uppercase; letter-spacing:.04em; }
        td { font-size:14px; }
        tr:last-child td { border-bottom:0; }
        .actions { display:flex; gap:8px; }
        .actions .btn { padding:8px 10px; font-size:13px; }
        .alert { padding:12px 14px; border-radius:8px; margin-bottom:16px; }
        .success { background:#dcfce7; color:#166534; }
        .empty { padding:40px; text-align:center; color:#64748b; }
        .role { padding:5px 9px; border-radius:999px; background:#eef2ff; color:#3730a3; font-size:12px; font-weight:700; }
        @media (max-width:760px) { .topbar,.toolbar { align-items:stretch; flex-direction:column; } .search input { width:100%; } .card { overflow-x:auto; } table { min-width:760px; } }
    </style>
</head>
<body>
<main class="shell">
    <div class="topbar">
        <h1>Pengguna</h1>
        <div class="toolbar">
            <a class="btn btn-secondary" href="<?= site_url('/') ?>">Beranda</a>
            <form class="search" method="get" action="<?= site_url('pengguna') ?>">
                <input type="search" name="q" value="<?= esc($search) ?>" placeholder="Cari nama, email, atau role">
                <button class="btn btn-secondary" type="submit">Cari</button>
            </form>
            <a class="btn btn-primary" href="<?= site_url('pengguna/create') ?>">+ Tambah Pengguna</a>
        </div>
    </div>

    <?php if (session('success')): ?>
        <div class="alert success"><?= esc(session('success')) ?></div>
    <?php endif ?>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>ID</th><th>Nama</th><th>Email</th><th>Role</th><th>ID Kamar</th><th>ID Transaksi</th><th>ID Scan</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($pengguna): ?>
                <?php foreach ($pengguna as $item): ?>
                    <tr>
                        <td><?= esc($item['id_pengguna']) ?></td>
                        <td><strong><?= esc($item['nama_pengguna']) ?></strong></td>
                        <td><?= esc($item['email']) ?></td>
                        <td><span class="role"><?= esc($item['role']) ?></span></td>
                        <td><?= esc($item['id_kamar']) ?></td>
                        <td><?= esc($item['id_transaksi']) ?></td>
                        <td><?= esc($item['id_scan']) ?></td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-secondary" href="<?= site_url('pengguna/edit/' . $item['id_pengguna']) ?>">Edit</a>
                                <form method="post" action="<?= site_url('pengguna/delete/' . $item['id_pengguna']) ?>" onsubmit="return confirm('Hapus pengguna ini?')">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php else: ?>
                <tr><td colspan="8" class="empty">Tidak ada data pengguna.</td></tr>
            <?php endif ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
