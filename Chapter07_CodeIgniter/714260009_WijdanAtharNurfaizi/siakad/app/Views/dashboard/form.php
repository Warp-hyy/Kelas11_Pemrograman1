<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $record ? 'Edit' : 'Tambah' ?> Data Mahasiswa</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6fb; color: #1f2937; }
        .shell { max-width: 720px; margin: 40px auto; padding: 0 20px; }
        .card { background: #fff; border-radius: 12px; padding: 28px; box-shadow: 0 8px 24px rgba(15,23,42,.08); }
        h1 { margin-top: 0; }
        .nav { display: flex; justify-content: flex-end; margin-bottom: 18px; }
        .grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
        label { display: block; font-weight: 700; margin-bottom: 7px; }
        input { width: 100%; box-sizing: border-box; padding: 11px 12px; border: 1px solid #d1d5db; border-radius: 8px; }
        .full { grid-column: 1 / -1; }
        .actions { display: flex; gap: 10px; margin-top: 20px; }
        .btn { border: 0; border-radius: 8px; padding: 11px 16px; text-decoration: none; cursor: pointer; font-weight: 700; }
        .primary { background: #2563eb; color: #fff; }
        .secondary { background: #e5e7eb; color: #1f2937; }
        .errors { background: #fee2e2; color: #991b1b; border-radius: 8px; padding: 12px; margin-bottom: 18px; }
        @media (max-width: 620px) { .grid { grid-template-columns: 1fr; } .full { grid-column: auto; } }
    </style>
</head>
<body>
<main class="shell">
    <div class="card">
        <nav class="nav"><a class="btn secondary" href="/">Beranda</a></nav>
        <h1><?= $record ? 'Edit Data Mahasiswa' : 'Tambah Data Mahasiswa' ?></h1>
        <?php if (session('errors')): ?>
            <div class="errors">
                <?php foreach (session('errors') as $error): ?>
                    <div><?= esc($error) ?></div>
                <?php endforeach ?>
            </div>
        <?php endif ?>
        <form method="post" action="<?= esc($action) ?>">
            <?= csrf_field() ?>
            <div class="grid">
                <div>
                    <label for="nim">NIM</label>
                    <input id="nim" name="nim" type="number" required value="<?= esc(old('nim', $record['nim'] ?? '')) ?>">
                </div>
                <div>
                    <label for="nama">Nama</label>
                    <input id="nama" name="nama" maxlength="60" required value="<?= esc(old('nama', $record['nama'] ?? '')) ?>">
                </div>
                <div>
                    <label for="kelas">Kelas</label>
                    <input id="kelas" name="kelas" maxlength="60" required value="<?= esc(old('kelas', $record['kelas'] ?? '')) ?>">
                </div>
                <div>
                    <label for="prodi">Prodi</label>
                    <input id="prodi" name="prodi" maxlength="60" required value="<?= esc(old('prodi', $record['prodi'] ?? '')) ?>">
                </div>
                <div>
                    <label for="keterangan">Keterangan</label>
                    <input id="keterangan" name="keterangan" maxlength="60" required value="<?= esc(old('keterangan', $record['keterangan'] ?? '')) ?>">
                </div>
                <div>
                    <label for="id_matkul">ID Mata Kuliah</label>
                    <input id="id_matkul" name="id_matkul" type="number" required value="<?= esc(old('id_matkul', $record['id_matkul'] ?? '')) ?>">
                </div>
            </div>
            <div class="actions">
                <button class="btn primary" type="submit"><?= $record ? 'Simpan Perubahan' : 'Tambah Data' ?></button>
                <a class="btn secondary" href="/dashboard">Kembali</a>
            </div>
        </form>
    </div>
</main>
</body>
</html>
