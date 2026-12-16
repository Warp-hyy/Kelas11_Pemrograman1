<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mahasiswa | Kelas 1A</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            color: #172033;
            background: #f3f6fb;
        }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; }
        .topbar { background: #173b70; color: #fff; padding: 18px 24px; }
        .topbar-inner, main { width: min(1120px, calc(100% - 32px)); margin: 0 auto; }
        .topbar-inner { display: flex; justify-content: space-between; align-items: center; gap: 16px; }
        .brand { font-size: 15px; font-weight: 700; letter-spacing: .04em; }
        .account { display: flex; align-items: center; gap: 12px; color: #e4edfa; font-size: 14px; }
        .account form { margin: 0; }
        .logout { border: 1px solid rgb(255 255 255 / 45%); border-radius: 7px; padding: 7px 11px; background: transparent; color: #fff; font: inherit; cursor: pointer; }
        .logout:hover { background: rgb(255 255 255 / 12%); }
        main { padding: 42px 0; }
        .heading { display: flex; justify-content: space-between; align-items: end; gap: 20px; margin-bottom: 24px; }
        h1 { margin: 0 0 8px; font-size: clamp(26px, 4vw, 36px); }
        .subheading { margin: 0; color: #64748b; }
        .button { display: inline-flex; align-items: center; justify-content: center; min-height: 42px; padding: 0 16px; border: 0; border-radius: 8px; background: #1769d2; color: #fff; font: inherit; font-weight: 650; text-decoration: none; cursor: pointer; }
        .button:hover { background: #1056b1; }
        .button-secondary { background: #e8eef7; color: #263b59; }
        .button-secondary:hover { background: #dce5f1; }
        .button-danger { background: #fff0ef; color: #a3312b; }
        .button-danger:hover { background: #ffe0dd; }
        .card { overflow: hidden; border: 1px solid #e3e9f2; border-radius: 14px; background: #fff; box-shadow: 0 8px 26px rgb(26 47 78 / 5%); }
        .notice { margin-bottom: 18px; padding: 13px 16px; border-radius: 8px; background: #e9f8ef; color: #17683a; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 15px 16px; border-bottom: 1px solid #edf0f5; vertical-align: middle; }
        th { background: #f8faff; color: #53647d; font-size: 12px; letter-spacing: .06em; text-transform: uppercase; }
        tbody tr:last-child td { border-bottom: 0; }
        .actions { display: flex; gap: 8px; align-items: center; }
        .actions .button { min-height: 34px; padding: 0 11px; font-size: 13px; }
        .actions form { margin: 0; }
        .empty { padding: 54px 20px; color: #64748b; text-align: center; }
        @media (max-width: 700px) {
            main { padding-top: 28px; }
            .heading { align-items: flex-start; flex-direction: column; }
            th, td { padding: 12px; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="<?= site_url('/') ?>" style="color:inherit;text-decoration:none">SISTEM AKADEMIK · KELAS 1A</a>
            <div class="account">
                <span><?= esc(session()->get('user_name')) ?></span>
                <form action="<?= site_url('logout') ?>" method="post">
                    <?= csrf_field() ?>
                    <button class="logout" type="submit">Keluar</button>
                </form>
            </div>
        </div>
    </header>
    <main>
        <div class="heading">
            <div>
                <h1>Data Mahasiswa</h1>
                <p class="subheading">Kelola data mahasiswa yang tersimpan di database kelas1a.</p>
            </div>
            <a class="button" href="<?= site_url('mahasiswa/baru') ?>">+ Tambah mahasiswa</a>
        </div>

        <?php if ($success = session()->getFlashdata('success')): ?>
            <div class="notice" role="status"><?= esc($success) ?></div>
        <?php endif ?>
        <?php if ($error = session()->getFlashdata('error')): ?>
            <div class="notice" role="alert" style="background:#fff0ef;color:#a3312b"><?= esc($error) ?></div>
        <?php endif ?>

        <section class="card" aria-label="Daftar mahasiswa">
            <?php if ($mahasiswa === []): ?>
                <div class="empty">
                    <p>Belum ada data mahasiswa.</p>
                    <a class="button" href="<?= site_url('mahasiswa/baru') ?>">Tambah data pertama</a>
                </div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>NIM</th>
                                <th>Nama mahasiswa</th>
                                <th>Kelas</th>
                                <th>Program studi</th>
                                <th>Keterangan</th>
                                <th>ID mata kuliah</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($mahasiswa as $row): ?>
                                <tr>
                                    <td><?= esc($row['nim']) ?></td>
                                    <td><?= esc($row['nama_mahasiswa']) ?></td>
                                    <td><?= esc($row['kelas']) ?></td>
                                    <td><?= esc($row['prodi']) ?></td>
                                    <td><?= esc($row['keterangan']) ?></td>
                                    <td><?= esc($row['id_matkul']) ?></td>
                                    <td>
                                        <div class="actions">
                                            <a class="button button-secondary" href="<?= site_url('mahasiswa/' . $row['nim'] . '/edit') ?>">Edit</a>
                                            <form action="<?= site_url('mahasiswa/' . $row['nim'] . '/hapus') ?>" method="post" onsubmit="return confirm('Hapus data mahasiswa ini?')">
                                                <?= csrf_field() ?>
                                                <button class="button button-danger" type="submit">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            <?php endif ?>
        </section>
    </main>
</body>
</html>
