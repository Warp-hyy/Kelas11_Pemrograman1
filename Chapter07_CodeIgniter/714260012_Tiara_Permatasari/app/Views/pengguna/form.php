<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $pengguna ? 'Edit' : 'Tambah' ?> Pengguna - Bobobox</title>
    <style>
        :root { --navy:#16233b; --orange:#ef7d32; --cream:#f7f8fa; --border:#e5e7eb; }
        * { box-sizing:border-box; }
        body { margin:0; font-family:Inter,Segoe UI,sans-serif; background:var(--cream); color:#1f2937; }
        .shell { max-width:760px; margin:32px auto; padding:0 20px; }
        h1 { color:var(--navy); margin:0 0 20px; }
        .card { background:white; border:1px solid var(--border); border-radius:14px; padding:24px; box-shadow:0 8px 24px rgba(22,35,59,.05); }
        .grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
        .field { margin-bottom:16px; }
        .field.full { grid-column:1/-1; }
        label { display:block; font-size:13px; font-weight:700; margin-bottom:7px; color:#475569; }
        input, select { width:100%; padding:11px 12px; border:1px solid var(--border); border-radius:8px; background:white; }
        .actions { display:flex; justify-content:flex-end; gap:10px; margin-top:8px; }
        .btn { border:0; border-radius:8px; padding:11px 16px; text-decoration:none; cursor:pointer; font-weight:700; }
        .btn-primary { background:var(--orange); color:white; }
        .btn-secondary { background:#edf1f5; color:var(--navy); }
        .errors { background:#fee2e2; color:#991b1b; padding:12px 14px; border-radius:8px; margin-bottom:16px; }
        @media (max-width:600px) { .grid { grid-template-columns:1fr; } }
    </style>
</head>
<body>
<main class="shell">
    <h1><?= $pengguna ? 'Edit Pengguna' : 'Tambah Pengguna' ?></h1>
    <div class="card">
        <?php if (session('errors')): ?>
            <div class="errors">
                <?php foreach (session('errors') as $error): ?>
                    <div><?= esc($error) ?></div>
                <?php endforeach ?>
            </div>
        <?php endif ?>

        <form method="post" action="<?= $pengguna ? site_url('pengguna/update/' . $pengguna['id_pengguna']) : site_url('pengguna') ?>">
            <?= csrf_field() ?>
            <div class="grid">
                <div class="field">
                    <label for="nama_pengguna">Nama Pengguna</label>
                    <input id="nama_pengguna" name="nama_pengguna" required maxlength="60" value="<?= esc(old('nama_pengguna', $pengguna['nama_pengguna'] ?? '')) ?>">
                </div>
                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" required maxlength="60" value="<?= esc(old('email', $pengguna['email'] ?? '')) ?>">
                </div>
                <div class="field">
                    <label for="password">Password<?= $pengguna ? ' (kosongkan jika tidak diubah)' : '' ?></label>
                    <input id="password" name="password" type="password" <?= $pengguna ? '' : 'required minlength="6"' ?> maxlength="60">
                </div>
                <div class="field">
                    <label for="role">Role</label>
                    <input id="role" name="role" required maxlength="60" value="<?= esc(old('role', $pengguna['role'] ?? '')) ?>" placeholder="Contoh: admin atau guest">
                </div>
                <div class="field">
                    <label for="id_kamar">ID Kamar</label>
                    <input id="id_kamar" name="id_kamar" type="number" min="0" value="<?= esc(old('id_kamar', $pengguna['id_kamar'] ?? 0)) ?>">
                </div>
                <div class="field">
                    <label for="id_transaksi">ID Transaksi</label>
                    <input id="id_transaksi" name="id_transaksi" type="number" min="0" value="<?= esc(old('id_transaksi', $pengguna['id_transaksi'] ?? 0)) ?>">
                </div>
                <div class="field full">
                    <label for="id_scan">ID Scan</label>
                    <input id="id_scan" name="id_scan" type="number" min="0" value="<?= esc(old('id_scan', $pengguna['id_scan'] ?? 0)) ?>">
                </div>
            </div>
            <div class="actions">
                <a class="btn btn-secondary" href="<?= site_url('pengguna') ?>">Batal</a>
                <button class="btn btn-primary" type="submit"><?= $pengguna ? 'Simpan Perubahan' : 'Tambah Pengguna' ?></button>
            </div>
        </form>
    </div>
</main>
</body>
</html>
