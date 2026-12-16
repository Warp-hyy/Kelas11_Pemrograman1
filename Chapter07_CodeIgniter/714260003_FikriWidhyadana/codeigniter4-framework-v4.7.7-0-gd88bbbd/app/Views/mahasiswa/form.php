<?php
$isEdit = $mahasiswa !== null;
$errors = session()->getFlashdata('errors') ?? [];
$fields = [
    'nama_mahasiswa' => ['Nama mahasiswa', $mahasiswa['nama_mahasiswa'] ?? '', 100],
    'kelas'          => ['Kelas', $mahasiswa['kelas'] ?? '', 50],
    'prodi'          => ['Program studi', $mahasiswa['prodi'] ?? '', 50],
    'keterangan'     => ['Keterangan', $mahasiswa['keterangan'] ?? '', 100],
    'id_matkul'      => ['ID mata kuliah', $mahasiswa['id_matkul'] ?? '', 50],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $isEdit ? 'Edit' : 'Tambah' ?> Mahasiswa | Kelas 1A</title>
    <style>
        :root { font-family: Inter, "Segoe UI", Arial, sans-serif; color: #172033; background: #f3f6fb; }
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; }
        .topbar { background: #173b70; color: #fff; padding: 18px 24px; }
        .topbar-inner, main { width: min(760px, calc(100% - 32px)); margin: 0 auto; }
        .brand { font-size: 15px; font-weight: 700; letter-spacing: .04em; }
        main { padding: 42px 0; }
        h1 { margin: 0 0 8px; font-size: clamp(26px, 4vw, 34px); }
        .subheading { margin: 0 0 24px; color: #64748b; }
        .card { padding: 26px; border: 1px solid #e3e9f2; border-radius: 14px; background: #fff; box-shadow: 0 8px 26px rgb(26 47 78 / 5%); }
        .field { margin-bottom: 18px; }
        label { display: block; margin-bottom: 7px; color: #34445d; font-size: 14px; font-weight: 650; }
        input { width: 100%; min-height: 44px; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 7px; background: #fff; color: #172033; font: inherit; }
        input:focus { border-color: #1769d2; outline: 3px solid rgb(23 105 210 / 15%); }
        input[readonly] { background: #f3f6fb; color: #64748b; }
        .help { margin: 6px 0 0; color: #64748b; font-size: 12px; }
        .error-box { margin-bottom: 20px; padding: 12px 16px; border-radius: 8px; background: #fff0ef; color: #a3312b; }
        .error-box ul { margin: 0; padding-left: 20px; }
        .actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 24px; }
        .button { display: inline-flex; align-items: center; justify-content: center; min-height: 42px; padding: 0 16px; border: 0; border-radius: 8px; background: #1769d2; color: #fff; font: inherit; font-weight: 650; text-decoration: none; cursor: pointer; }
        .button:hover { background: #1056b1; }
        .button-secondary { background: #e8eef7; color: #263b59; }
        .button-secondary:hover { background: #dce5f1; }
        @media (max-width: 540px) { main { padding-top: 28px; } .card { padding: 20px; } }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner"><div class="brand">SISTEM AKADEMIK · KELAS 1A</div></div>
    </header>
    <main>
        <h1><?= $isEdit ? 'Edit mahasiswa' : 'Tambah mahasiswa' ?></h1>
        <p class="subheading"><?= $isEdit ? 'Perbarui informasi mahasiswa.' : 'Isi formulir berikut untuk menambahkan data mahasiswa.' ?></p>
        <section class="card">
            <?php if ($errors !== []): ?>
                <div class="error-box" role="alert">
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endif ?>
            <?php if ($error = session()->getFlashdata('error')): ?>
                <div class="error-box" role="alert"><?= esc($error) ?></div>
            <?php endif ?>

            <form action="<?= $isEdit ? site_url('mahasiswa/' . $mahasiswa['nim']) : site_url('mahasiswa') ?>" method="post">
                <?= csrf_field() ?>
                <div class="field">
                    <label for="nim">NIM</label>
                    <?php if ($isEdit): ?>
                        <input id="nim" type="text" value="<?= esc($mahasiswa['nim']) ?>" readonly>
                    <?php else: ?>
                        <input id="nim" name="nim" type="number" min="1" max="2147483647" value="<?= esc(old('nim', '')) ?>" required>
                        <p class="help">NIM harus unik dan berupa angka.</p>
                    <?php endif ?>
                </div>

                <?php foreach ($fields as $name => [$label, $value, $maxLength]): ?>
                    <div class="field">
                        <label for="<?= esc($name) ?>"><?= esc($label) ?></label>
                        <input id="<?= esc($name) ?>" name="<?= esc($name) ?>" type="text" maxlength="<?= esc($maxLength) ?>" value="<?= esc(old($name, $value)) ?>" required>
                    </div>
                <?php endforeach ?>

                <div class="actions">
                    <button class="button" type="submit"><?= $isEdit ? 'Simpan perubahan' : 'Simpan mahasiswa' ?></button>
                    <a class="button button-secondary" href="<?= site_url('mahasiswa') ?>">Batal</a>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
