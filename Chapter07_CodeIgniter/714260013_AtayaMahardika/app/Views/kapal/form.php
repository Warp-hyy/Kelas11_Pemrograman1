<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $mode === 'edit' ? 'Edit' : 'Tambah' ?> Data Kapal</title>
    <style>
        :root { --navy:#0f172a; --blue:#2563eb; --line:#cbd5e1; --danger:#dc2626; }
        * { box-sizing:border-box; }
        body { margin:0; background:#f8fafc; color:var(--navy); font-family:Inter,Segoe UI,sans-serif; }
        .container { max-width:720px; margin:auto; padding:32px 20px; }
        .card { background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; box-shadow:0 8px 24px rgba(15,23,42,.05); }
        h1 { margin:0 0 24px; }
        .field { margin-bottom:16px; }
        label { display:block; margin-bottom:7px; font-weight:600; }
        input { width:100%; border:1px solid var(--line); border-radius:8px; padding:11px 12px; font:inherit; }
        input:focus { outline:3px solid rgba(37,99,235,.12); border-color:var(--blue); }
        .error { color:var(--danger); margin-top:6px; font-size:.9rem; }
        .actions { display:flex; gap:10px; margin-top:24px; }
        .btn { border:0; border-radius:8px; padding:11px 16px; text-decoration:none; cursor:pointer; font-weight:600; }
        .btn-primary { background:var(--blue); color:#fff; }
        .btn-secondary { background:#e2e8f0; color:var(--navy); }
    </style>
</head>
<body>
<main class="container">
    <div class="card">
        <h1><?= $mode === 'edit' ? 'Edit' : 'Tambah' ?> Data Kapal</h1>

        <?php $action = $mode === 'edit'
            ? base_url('kapal/update/' . old('nomor_kip', $kapal['nomor_kip']))
            : base_url('kapal/store') ?>
        <form action="<?= $action ?>" method="post">
            <?= csrf_field() ?>

            <div class="field">
                <label for="nomor_kip">Nomor KIP</label>
                <input id="nomor_kip" name="nomor_kip" type="number" value="<?= esc(old('nomor_kip', $kapal['nomor_kip'] ?? '')) ?>" <?= $mode === 'edit' ? 'readonly' : '' ?> required>
                <?php if ($errors = session()->getFlashdata('errors')): ?>
                    <?php if (isset($errors['nomor_kip'])): ?><div class="error"><?= esc($errors['nomor_kip']) ?></div><?php endif ?>
                <?php endif ?>
            </div>

            <div class="field">
                <label for="equipment">Equipment</label>
                <input id="equipment" name="equipment" value="<?= esc(old('equipment', $kapal['equipment'] ?? '')) ?>" required>
                <?php if ($errors = session()->getFlashdata('errors')): ?>
                    <?php if (isset($errors['equipment'])): ?><div class="error"><?= esc($errors['equipment']) ?></div><?php endif ?>
                <?php endif ?>
            </div>

            <div class="field">
                <label for="keterangan">Keterangan</label>
                <input id="keterangan" name="keterangan" value="<?= esc(old('keterangan', $kapal['keterangan'] ?? '')) ?>" required>
                <?php if ($errors = session()->getFlashdata('errors')): ?>
                    <?php if (isset($errors['keterangan'])): ?><div class="error"><?= esc($errors['keterangan']) ?></div><?php endif ?>
                <?php endif ?>
            </div>

            <div class="field">
                <label for="jam_stop">Jam Stop</label>
                <input id="jam_stop" name="jam_stop" type="number" value="<?= esc(old('jam_stop', $kapal['jam_stop'] ?? '')) ?>" required>
                <?php if ($errors = session()->getFlashdata('errors')): ?>
                    <?php if (isset($errors['jam_stop'])): ?><div class="error"><?= esc($errors['jam_stop']) ?></div><?php endif ?>
                <?php endif ?>
            </div>

            <div class="actions">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <a class="btn btn-secondary" href="<?= base_url('kapal') ?>">Batal</a>
            </div>
        </form>
    </div>
</main>
</body>
</html>
