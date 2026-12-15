<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $mahasiswa ? 'Edit' : 'Tambah' ?> Mahasiswa - SIAKAD</title>
    <style>
        :root{--navy:#13263d;--blue:#174a8b;--orange:#c75f00;--ink:#17263d;--muted:#5e6f84;--line:#dce4ee}
        *{box-sizing:border-box} body{margin:0;font-family:"Segoe UI",Arial,sans-serif;background:#fff;color:var(--ink)}
        .topbar{height:68px;background:var(--navy);color:#fff;display:flex;align-items:center;justify-content:space-between;padding:0 40px;font-weight:700}        .brand{display:flex;align-items:center;gap:12px}.brand-mark{width:36px;height:36px;border:2px solid #ffad42;border-radius:9px;display:grid;place-items:center;color:#ffad42}
        .nav{display:flex;align-items:center;gap:7px}.nav a{color:#d8e6ed;text-decoration:none;padding:9px 12px;border-radius:6px;font-size:14px}.nav a:hover,.nav a.active{background:#24415d;color:#fff}
        .wrap{max-width:820px;margin:32px auto;padding:0 24px}.heading{margin-bottom:18px}.heading h1{margin:0;font-size:25px}.heading a{color:var(--blue);text-decoration:none;font-size:14px}
        .card{background:#fff;border:1px solid var(--line);border-radius:10px;padding:24px;box-shadow:0 4px 18px rgba(19,38,61,.05)}
        .grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}.field.full{grid-column:1/-1}.field label{display:block;font-weight:600;font-size:14px;margin-bottom:7px}.field input{width:100%;border:1px solid #ccd6dc;border-radius:7px;padding:11px;font:inherit}.field input:focus{outline:2px solid #9bd0dc;border-color:#80b8c5}
        .actions{display:flex;justify-content:flex-end;gap:8px;margin-top:22px}.btn{border:0;border-radius:7px;padding:10px 15px;text-decoration:none;font-weight:600;cursor:pointer}.btn-primary{background:var(--orange);color:#fff}.btn-secondary{background:#edf2f8;color:#174a8b}
        .alert{background:#fff1f0;color:#b42318;border:1px solid #ffd2cf;border-radius:7px;padding:12px;margin-bottom:16px}.alert ul{margin:5px 0 0;padding-left:18px}
        @media(max-width:650px){.wrap{padding:0 14px}.grid{grid-template-columns:1fr}.field.full{grid-column:auto}}
        @media(max-width:520px){.topbar{height:auto;min-height:68px;align-items:flex-start;flex-direction:column;gap:10px;padding:12px 16px}.nav{width:100%;overflow-x:auto}.nav a{white-space:nowrap;padding:8px 10px}}
    </style>
</head>
<body>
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
    <div class="heading"><a href="<?= site_url('mahasiswa') ?>">← Kembali ke daftar</a><h1><?= $mahasiswa ? 'Edit Data Mahasiswa' : 'Tambah Mahasiswa' ?></h1></div>
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert"><strong>Periksa kembali data berikut:</strong><ul><?php foreach (session()->getFlashdata('errors') as $error): ?><li><?= esc($error) ?></li><?php endforeach ?></ul></div>
    <?php endif ?>
    <?php $value = fn($key) => old($key, $mahasiswa[$key] ?? ''); ?>
    <form class="card" method="post" action="<?= $mahasiswa ? site_url('mahasiswa/update/' . $mahasiswa['nim']) : site_url('mahasiswa/store') ?>">
        <?= csrf_field() ?>
        <div class="grid">
            <div class="field"><label for="nim">NIM</label><input id="nim" name="nim" type="text" maxlength="20" value="<?= esc($value('nim')) ?>" required></div>
            <div class="field">
                <label for="nama_mahasiswa">Nama Mahasiswa</label>
                <input id="nama_mahasiswa" name="nama_mahasiswa" maxlength="60" value="<?= esc($value('nama_mahasiswa')) ?>" required>
            </div>
            <div class="field"><label for="kelas">Kelas</label><input id="kelas" name="kelas" maxlength="60" value="<?= esc($value('kelas')) ?>" required></div>
            <div class="field"><label for="prodi">Prodi</label><input id="prodi" name="prodi" maxlength="60" value="<?= esc($value('prodi')) ?>" required></div>
            <div class="field"><label for="keterangan">Keterangan</label><input id="keterangan" name="keterangan" maxlength="60" value="<?= esc($value('keterangan')) ?>" required></div>
            <div class="field"><label for="id_matkul">ID Matkul</label><input id="id_matkul" name="id_matkul" maxlength="10" value="<?= esc($value('id_matkul')) ?>" required></div>
        </div>
        <div class="actions">
            <a class="btn btn-secondary" href="<?= site_url('mahasiswa') ?>">Batal</a>
            <button class="btn btn-primary" type="submit">Simpan</button>
        </div>
    </form>
</main>
</body>
</html>
