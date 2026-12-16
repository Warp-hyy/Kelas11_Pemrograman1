<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Kelas 1A</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6fb; color: #1f2937; }
        .shell { max-width: 1200px; margin: 0 auto; padding: 32px 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .nav { display: flex; gap: 8px; align-items: center; }
        h1 { margin: 0; }
        .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 20px; }
        .stat { background: #fff; border-radius: 12px; padding: 18px; box-shadow: 0 6px 18px rgba(15,23,42,.06); }
        .stat strong { display: block; font-size: 28px; color: #2563eb; }
        .toolbar { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
        .search { display: flex; gap: 8px; }
        input { padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; min-width: 260px; }
        .btn { display: inline-block; border: 0; border-radius: 8px; padding: 10px 14px; text-decoration: none; cursor: pointer; font-weight: 700; }
        .primary { background: #2563eb; color: #fff; }
        .danger { background: #dc2626; color: #fff; }
        .edit { background: #f59e0b; color: #111827; }
        .table-card { overflow-x: auto; background: #fff; border-radius: 12px; box-shadow: 0 6px 18px rgba(15,23,42,.06); }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 13px 14px; border-bottom: 1px solid #e5e7eb; white-space: nowrap; }
        th { background: #1f2937; color: #fff; }
        tr:last-child td { border-bottom: 0; }
        .actions { display: flex; gap: 7px; }
        .actions form { margin: 0; }
        .nav form { margin: 0; }
        .alert { border-radius: 8px; padding: 12px 14px; margin-bottom: 16px; }
        .success { background: #dcfce7; color: #166534; }
        .error { background: #fee2e2; color: #991b1b; }
        .empty { text-align: center; color: #6b7280; padding: 28px; }
        @media (max-width: 760px) {
            .header, .toolbar { align-items: stretch; flex-direction: column; }
            .stats { grid-template-columns: 1fr; }
            .search { flex-direction: column; }
            input { min-width: 0; width: 100%; }
        }
    </style>
</head>
<body>
<main class="shell">
    <div class="header">
        <div>
            <h1>Dashboard Kelas 1A</h1>
            <p>Database kelas1a / tabel falah_production</p>
        </div>
        <nav class="nav">
            <a class="btn" href="/">Beranda</a>
            <a class="btn primary" href="/dashboard/create">+ Tambah Data</a>
            <form method="post" action="/logout">
                <?= csrf_field() ?>
                <button class="btn" type="submit">Keluar</button>
            </form>
        </nav>
    </div>

    <?php if (session('success')): ?>
        <div class="alert success"><?= esc(session('success')) ?></div>
    <?php elseif (session('error')): ?>
        <div class="alert error"><?= esc(session('error')) ?></div>
    <?php endif ?>

    <?php
        $courses = [];
        foreach ($records as $record) {
            $courses[$record['id_matkul']] = true;
        }
    ?>
    <div class="stats">
        <div class="stat"><span>Total Data</span><strong><?= count($records) ?></strong></div>
        <div class="stat"><span>Jumlah Mata Kuliah</span><strong><?= count($courses) ?></strong></div>
        <div class="stat"><span>Database</span><strong>kelas1a</strong></div>
    </div>

    <div class="toolbar">
        <form class="search" method="get" action="/dashboard">
            <input name="q" value="<?= esc($search) ?>" placeholder="Cari NIM, nama, kelas, prodi...">
            <button class="btn primary" type="submit">Cari</button>
        </form>
        <?php if ($search !== ''): ?>
            <a class="btn" href="/dashboard">Reset</a>
        <?php endif ?>
    </div>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>NIM</th><th>Nama</th><th>Kelas</th><th>Prodi</th><th>Keterangan</th><th>ID Matkul</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($records): ?>
                <?php foreach ($records as $record): ?>
                    <tr>
                        <td><?= esc($record['nim']) ?></td>
                        <td><?= esc($record['nama']) ?></td>
                        <td><?= esc($record['kelas']) ?></td>
                        <td><?= esc($record['prodi']) ?></td>
                        <td><?= esc($record['keterangan']) ?></td>
                        <td><?= esc($record['id_matkul']) ?></td>
                        <td>
                            <div class="actions">
                                <a class="btn edit" href="/dashboard/edit/<?= esc($record['nim']) ?>">Edit</a>
                                <form method="post" action="/dashboard/delete/<?= esc($record['nim']) ?>" onsubmit="return confirm('Hapus data ini?')">
                                    <?= csrf_field() ?>
                                    <button class="btn danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php else: ?>
                <tr><td class="empty" colspan="7">Tidak ada data ditemukan.</td></tr>
            <?php endif ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
