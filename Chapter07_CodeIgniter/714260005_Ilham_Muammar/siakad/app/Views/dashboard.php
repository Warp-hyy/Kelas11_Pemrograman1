<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Beranda - SIAKAD</title>
    <style>
        :root{--navy:#13263d;--blue:#174a8b;--orange:#c75f00;--ink:#17263d;--muted:#5e6f84;--line:#dce4ee}
        *{box-sizing:border-box}body{margin:0;font-family:"Segoe UI",Arial,sans-serif;background:#fff;color:var(--ink)}
        .topbar{height:68px;background:var(--navy);color:#fff;display:flex;align-items:center;justify-content:space-between;padding:0 40px;font-weight:700}
        .brand{display:flex;align-items:center;gap:12px}.brand-mark{width:36px;height:36px;border:2px solid #ffad42;border-radius:9px;display:grid;place-items:center;color:#ffad42}
        .nav{display:flex;gap:8px}.nav a{color:#d8e6ed;text-decoration:none;padding:9px 13px;border-radius:6px}.nav a.active,.nav a:hover{background:#24415d;color:#fff}
        .wrap{max-width:1180px;margin:38px auto;padding:0 24px}.welcome{display:flex;justify-content:space-between;align-items:center;margin-bottom:26px}
        h1{font-size:28px;margin:0 0 7px;color:var(--navy)}.subtitle{color:var(--muted);font-size:15px}.btn{display:inline-block;background:var(--orange);color:#fff;text-decoration:none;font-weight:600;padding:11px 16px;border-radius:7px}
        .stats{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin-bottom:22px}
        .stat,.panel{background:#fff;border:1px solid var(--line);border-radius:10px;box-shadow:0 4px 18px rgba(19,38,61,.05)}
        .stat{padding:21px}.stat-label{color:var(--muted);font-size:14px}.stat-number{font-size:30px;font-weight:700;margin-top:9px;color:var(--navy)}.stat-icon{float:right;color:var(--blue);background:#edf2f8;border-radius:9px;padding:8px}
        .panel-head{padding:18px 20px;border-bottom:1px solid var(--line);display:flex;justify-content:space-between;align-items:center}
        h2{font-size:17px;margin:0}.panel-head a{color:var(--blue);font-size:14px;text-decoration:none;font-weight:600}
        .table-wrap{overflow-x:auto}.table{width:100%;border-collapse:collapse}.table th{background:#f7f9fc;text-align:left;color:#4e6075;font-size:12px;text-transform:uppercase;letter-spacing:.04em;padding:12px 16px;border-bottom:1px solid var(--line)}
        .table td{padding:13px 16px;border-bottom:1px solid #edf1f3;font-size:14px}.table tr:last-child td{border-bottom:0}.table a{color:var(--blue);text-decoration:none;font-weight:600}
        .empty{text-align:center;color:var(--muted);padding:30px}.footer{color:var(--muted);font-size:13px;margin-top:22px}
        @media(max-width:750px){.topbar{padding:0 16px}.nav a{padding:8px}.wrap{padding:0 14px}.welcome{align-items:flex-start;gap:16px;flex-direction:column}.stats{grid-template-columns:1fr}}
    </style>
</head>
<body>
<header class="topbar">
    <div class="brand"><div class="brand-mark">S</div><span>Sistem Akademik</span></div>
    <nav class="nav" aria-label="Navigasi utama">
        <a href="<?= site_url('/') ?>">Beranda</a>
        <a class="active" href="<?= site_url('dashboard') ?>">Dashboard</a>
        <a href="<?= site_url('mahasiswa') ?>">Mahasiswa</a>
        <a href="<?= site_url('logout') ?>">Keluar</a>
    </nav>
</header>
<main class="wrap">
    <section class="welcome">
        <div><h1>Selamat datang</h1><div class="subtitle">Ringkasan data akademik dari database kelas1a.</div></div>
        <a class="btn" href="<?= site_url('mahasiswa/create') ?>">+ Tambah Mahasiswa</a>
    </section>
    <section class="stats" aria-label="Ringkasan data">
        <article class="stat"><span class="stat-icon">NIM</span><div class="stat-label">Total Mahasiswa</div><div class="stat-number"><?= esc($totalMahasiswa) ?></div></article>
        <article class="stat"><span class="stat-icon">CRUD</span><div class="stat-label">Pengelolaan Data</div><div class="stat-number">Aktif</div></article>
        <article class="stat"><span class="stat-icon">DB</span><div class="stat-label">Database</div><div class="stat-number">kelas1a</div></article>
    </section>
    <section class="panel">
        <div class="panel-head"><h2>Mahasiswa terbaru</h2><a href="<?= site_url('mahasiswa') ?>">Lihat semua →</a></div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>NIM</th><th>Nama</th><th>Kelas</th><th>Program Studi</th><th>ID Matkul</th><th></th></tr></thead>
                <tbody>
                <?php if ($mahasiswaTerbaru): foreach ($mahasiswaTerbaru as $row): ?>
                    <tr>
                        <td><?= esc($row['nim']) ?></td>
                        <td><strong><?= esc($row['nama_mahasiswa']) ?></strong></td>
                        <td><?= esc($row['kelas']) ?></td>
                        <td><?= esc($row['prodi']) ?></td>
                        <td><?= esc($row['id_matkul']) ?></td>
                        <td><a href="<?= site_url('mahasiswa/edit/' . $row['nim']) ?>">Edit</a></td>
                    </tr>
                <?php endforeach; else: ?>
                    <tr><td class="empty" colspan="6">Belum ada data mahasiswa.</td></tr>
                <?php endif ?>
                </tbody>
            </table>
        </div>
    </section>
    <div class="footer">SIAKAD · Dashboard pengelolaan mahasiswa</div>
</main>
</body>
</html>
