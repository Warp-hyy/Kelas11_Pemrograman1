<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Kapal</title>
    <style>
        :root { --navy:#0f172a; --blue:#2563eb; --line:#e2e8f0; --muted:#64748b; }
        * { box-sizing:border-box; }
        body { margin:0; background:#f8fafc; color:var(--navy); font-family:Inter,Segoe UI,sans-serif; }
        .container { max-width:1100px; margin:auto; padding:32px 20px; }
        .header { display:flex; justify-content:space-between; align-items:center; margin-bottom:24px; }
        h1 { margin:0; }
        .card { background:#fff; border:1px solid var(--line); border-radius:12px; box-shadow:0 8px 24px rgba(15,23,42,.05); overflow:hidden; }
        table { width:100%; border-collapse:collapse; }
        th,td { padding:14px 16px; text-align:left; border-bottom:1px solid var(--line); }
        th { background:#f1f5f9; font-size:.82rem; text-transform:uppercase; letter-spacing:.04em; }
        tr:last-child td { border-bottom:0; }
        .btn { display:inline-block; border:0; border-radius:8px; padding:10px 14px; text-decoration:none; cursor:pointer; font-weight:600; }
        .btn-primary { background:var(--blue); color:#fff; }
        .btn-secondary { background:#e2e8f0; color:var(--navy); }
        .btn-danger { background:#dc2626; color:#fff; }
        .actions { display:flex; gap:8px; }
        .alert { margin-bottom:16px; border-radius:8px; padding:12px 16px; background:#dcfce7; color:#166534; }
        .empty { text-align:center; color:var(--muted); padding:32px; }
        @media(max-width:700px) { .header{align-items:flex-start;gap:16px}.card{overflow-x:auto} table{min-width:680px} }
    </style>
</head>
<body>
<main class="container">
    <div class="header">
        <h1>Data Kapal</h1>
    <div class="actions">
        <a class="btn btn-secondary" href="<?= base_url('/') ?>">← Beranda</a>
        <a class="btn btn-primary" href="<?= base_url('kapal/create') ?>">+ Tambah Data</a>
        <a class="btn btn-secondary" href="<?= base_url('profil') ?>">Profil</a>
    </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert"><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif ?>

    <div class="card">
        <table>
            <thead>
            <tr>
                <th>Nomor KIP</th>
                <th>Equipment</th>
                <th>Keterangan</th>
                <th>Jam Stop</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
            <?php if ($kapal): ?>
                <?php foreach ($kapal as $row): ?>
                    <tr>
                        <td><?= esc($row['nomor_kip']) ?></td>
                        <td><?= esc($row['equipment']) ?></td>
                        <td><?= esc($row['keterangan']) ?></td>
                        <td><?= esc($row['jam_stop']) ?></td>
                        <td>
                            <div class="actions">
                                <a class="btn btn-secondary" href="<?= base_url('kapal/edit/' . $row['nomor_kip']) ?>">Edit</a>
                                <form action="<?= base_url('kapal/delete/' . $row['nomor_kip']) ?>" method="post" onsubmit="return confirm('Hapus data ini?')">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-danger" type="submit">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach ?>
            <?php else: ?>
                <tr><td class="empty" colspan="5">Belum ada data kapal.</td></tr>
            <?php endif ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
