<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> | SIAKAD</title>
    <link rel="stylesheet" href="<?= base_url('css/mahasiswa.css') ?>">
</head>
<body>
    <main class="page-shell page-shell-narrow">
        <header class="topbar">
            <a class="brand" href="<?= site_url('/') ?>">
                <span class="brand-mark">S</span>
                <span><strong>SIAKAD</strong><small>Panel akademik</small></span>
            </a>
            <div class="topbar-account">
                <a class="back-link" href="<?= site_url('mahasiswa') ?>">← Kembali ke daftar</a>
                <form method="post" action="<?= site_url('logout') ?>">
                    <?= csrf_field() ?>
                    <button class="logout-button" type="submit">Keluar</button>
                </form>
            </div>
        </header>

        <section class="page-heading form-heading">
            <div>
                <p class="eyebrow">DATA AKADEMIK</p>
                <h1><?= esc($formTitle) ?></h1>
                <p class="subtitle">Lengkapi informasi sesuai data mahasiswa.</p>
            </div>
        </section>

        <?php if ($error = session()->getFlashdata('error')): ?>
            <div class="alert alert-error" role="alert"><?= esc($error) ?></div>
        <?php endif ?>

        <?php if ($errors !== []): ?>
            <div class="alert alert-error" role="alert">
                <strong>Periksa kembali data berikut:</strong>
                <ul>
                    <?php foreach ($errors as $message): ?>
                        <li><?= esc($message) ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
        <?php endif ?>

        <section class="content-card form-card">
            <form method="post" action="<?= esc($action) ?>">
                <?= csrf_field() ?>
                <div class="form-grid">
                    <div class="field">
                        <label for="nim">NIM <span>*</span></label>
                        <input id="nim" name="nim" type="number" min="1" max="2147483647" value="<?= esc(old('nim', $student['nim'] ?? '')) ?>" required>
                        <small>NIM harus unik dan berupa angka.</small>
                    </div>
                    <div class="field">
                        <label for="nama_mahasiswa">Nama mahasiswa <span>*</span></label>
                        <input id="nama_mahasiswa" name="nama_mahasiswa" type="text" maxlength="30" value="<?= esc(old('nama_mahasiswa', $student['nama_mahasiswa'] ?? '')) ?>" required>
                    </div>
                    <div class="field">
                        <label for="kelas">Kelas <span>*</span></label>
                        <input id="kelas" name="kelas" type="text" maxlength="30" value="<?= esc(old('kelas', $student['kelas'] ?? '')) ?>" required>
                    </div>
                    <div class="field">
                        <label for="prodi">Program studi <span>*</span></label>
                        <input id="prodi" name="prodi" type="text" maxlength="30" value="<?= esc(old('prodi', $student['prodi'] ?? '')) ?>" required>
                    </div>
                    <div class="field">
                        <label for="id_matkul">ID mata kuliah <span>*</span></label>
                        <input id="id_matkul" name="id_matkul" type="text" maxlength="30" value="<?= esc(old('id_matkul', $student['id_matkul'] ?? '')) ?>" required>
                    </div>
                    <div class="field field-wide">
                        <label for="keterangan">Keterangan <span>*</span></label>
                        <textarea id="keterangan" name="keterangan" maxlength="50" rows="3" required><?= esc(old('keterangan', $student['keterangan'] ?? '')) ?></textarea>
                    </div>
                </div>
                <div class="form-actions">
                    <a class="button button-light" href="<?= site_url('mahasiswa') ?>">Batal</a>
                    <button class="button button-primary" type="submit"><?= isset($student['nim']) ? 'Simpan perubahan' : 'Simpan mahasiswa' ?></button>
                </div>
            </form>
        </section>
        <footer class="footer">SIAKAD <span>·</span> Sistem informasi akademik</footer>
    </main>
</body>
</html>
