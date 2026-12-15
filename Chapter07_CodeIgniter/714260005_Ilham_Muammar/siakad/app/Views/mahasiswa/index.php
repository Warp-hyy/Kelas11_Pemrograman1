<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mahasiswa - SIAKAD</title>
    <style>
        :root{--navy:#13263d;--blue:#174a8b;--orange:#c75f00;--sky:#edf2f8;--ink:#17263d;--muted:#5e6f84;--line:#dce4ee}
        *{box-sizing:border-box} body{margin:0;font-family:"Segoe UI",Arial,sans-serif;background:#fff;color:var(--ink)}
        .shell{min-height:100vh}.topbar{height:68px;background:var(--navy);color:#fff;display:flex;align-items:center;justify-content:space-between;padding:0 40px;font-weight:700}
        .brand{display:flex;align-items:center;gap:12px}.brand-mark{width:36px;height:36px;border:2px solid #ffad42;border-radius:9px;display:grid;place-items:center;color:#ffad42}
        .nav{display:flex;align-items:center;gap:7px}.nav a{color:#d8e6ed;text-decoration:none;padding:9px 12px;border-radius:6px;font-size:14px}.nav a:hover,.nav a.active{background:#24415d;color:#fff}
        .wrap{max-width:1180px;margin:32px auto;padding:0 24px}.heading{display:flex;justify-content:space-between;align-items:center;margin-bottom:22px}
        h1{margin:0;font-size:25px}.subtitle{color:var(--muted);margin-top:5px;font-size:14px}
        .btn{border:0;border-radius:7px;padding:10px 15px;text-decoration:none;font-weight:600;cursor:pointer;display:inline-block}
        .btn-primary{background:var(--orange);color:#fff}.btn-secondary{background:#edf2f8;color:#174a8b}.btn-danger{background:#b42318;color:#fff;padding:7px 10px;font-size:13px}
        .card{background:#fff;border:1px solid var(--line);border-radius:10px;overflow:hidden;box-shadow:0 4px 18px rgba(19,38,61,.05)}
        .toolbar{display:flex;justify-content:space-between;gap:12px;padding:16px;border-bottom:1px solid var(--line)}
        .search{display:flex;gap:8px}.search input{width:260px;padding:9px 11px;border:1px solid #ccd6dc;border-radius:7px}
        .table{width:100%;border-collapse:collapse}.table th{background:#f7f9fc;text-align:left;color:#4e6075;font-size:12px;text-transform:uppercase;letter-spacing:.04em;padding:12px 14px;border-bottom:1px solid var(--line)}
        .table td{padding:13px 14px;border-bottom:1px solid #edf1f3;font-size:14px}.table tr:hover td{background:#fbfdfe}.actions{display:flex;gap:6px}
        .alert{padding:12px 15px;border-radius:7px;margin-bottom:16px}.alert-success{background:#eaf7ef;color:#287a46;border:1px solid #bee5cb}
        .empty{text-align:center;color:var(--muted);padding:35px}.pagination{padding:14px}.pager a,.pager strong{display:inline-block;margin-right:5px;padding:6px 10px;border:1px solid var(--line);border-radius:5px;text-decoration:none;color:var(--ink)}
        form.inline{display:inline}
        @media(max-width:800px){.topbar{padding:0 20px}.wrap{padding:0 14px}.heading,.toolbar{align-items:flex-start;flex-direction:column}.table-wrap{overflow-x:auto}.search,.search input{width:100%}.search{width:100%}}
        @media(max-width:520px){.topbar{height:auto;min-height:68px;align-items:flex-start;flex-direction:column;gap:10px;padding:12px 16px}.nav{width:100%;overflow-x:auto}.nav a{white-space:nowrap;padding:8px 10px}}
    </style>
</head>
<body>
<div class="shell">
    <header class="topbar">
        <div class="brand"><div class="brand-mark">S</div><span>Sistem Akademik</span></div>
        <nav class="nav" aria-label="Navigasi utama">
            <a href="<?= site_url('/') ?>">Beranda</a>
            <a href="<?= site_url('dashboard') ?>">Dashboard</a>
            <a class="active" href="<?= site_url('mahasiswa') ?>" aria-current="page">Mahasiswa</a>
            <a href="<?= site_url('logout') ?>">Keluar</a>
        </nav>
    </header>
    <main class="wrap">
        <div class="heading">
            <div><h1>Data Mahasiswa</h1><div class="subtitle">Kelola informasi mahasiswa akademik</div></div>
            <a class="btn btn-primary" href="<?= site_url('mahasiswa/create') ?>">+ Tambah Mahasiswa</a>
        </div>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif ?>
        <section class="card">
            <div class="toolbar">
                <form class="search" method="get" action="<?= site_url('mahasiswa') ?>">
                    <input type="search" name="q" value="<?= esc($keyword) ?>" placeholder="Cari NIM, nama, kelas, atau prodi">
                    <button class="btn btn-primary" type="submit">Cari</button>
                    <?php if ($keyword !== ''): ?><a class="btn btn-secondary" href="<?= site_url('mahasiswa') ?>">Reset</a><?php endif ?>
                </form>
            </div>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>NIM</th><th>Nama Mahasiswa</th><th>Kelas</th><th>Prodi</th><th>Keterangan</th><th>ID Matkul</th><th>Aksi</th></tr></thead>
                    <tbody>
                    <?php if ($mahasiswa): foreach ($mahasiswa as $row): ?>
                        <tr>
                            <td><?= esc($row['nim']) ?></td><td><strong><?= esc($row['nama_mahasiswa']) ?></strong></td>
                            <td><?= esc($row['kelas']) ?></td><td><?= esc($row['prodi']) ?></td>
                            <td><?= esc($row['keterangan']) ?></td><td><?= esc($row['id_matkul']) ?></td>
                            <td><div class="actions">
                                <a class="btn btn-secondary" href="<?= site_url('mahasiswa/edit/' . $row['nim']) ?>">Edit</a>
                                <form class="inline" method="post" action="<?= site_url('mahasiswa/delete/' . $row['nim']) ?>" onsubmit="return confirm('Hapus data mahasiswa ini?')">
                                    <?= csrf_field() ?><button class="btn btn-danger" type="submit">Hapus</button>
                                </form>
                            </div></td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr><td class="empty" colspan="7">Tidak ada data mahasiswa.</td></tr>
                    <?php endif ?>
                    </tbody>
                </table>
            </div>
            <?php if ($pager && $pager->getPageCount() > 1): ?><div class="pagination"><?= $pager->links() ?></div><?php endif ?>
        </section>
    </main>
</div>
</body>
</html>
