<?= $this->extend('mahasiswa/layout') ?>

<?= $this->section('content') ?>
<div class="breadcrumbs">
    <a href="<?= site_url('mahasiswa') ?>">Data Mahasiswa</a>
    <span>/</span>
    <span><?= esc($title) ?></span>
</div>

<section class="form-heading">
    <p class="eyebrow"><?= $isEdit ? 'PERBARUI DATA' : 'DATA AKADEMIK' ?></p>
    <h1><?= esc($title) ?></h1>
    <p class="subtitle"><?= $isEdit ? 'Ubah informasi mahasiswa yang diperlukan.' : 'Lengkapi informasi mahasiswa untuk menyimpan data baru.' ?></p>
</section>

<section class="form-panel">
    <?php if ($validation->getErrors() !== []): ?>
        <div class="alert alert-error">
            <strong>Data belum dapat disimpan.</strong>
            <ul>
                <?php foreach ($validation->getErrors() as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif ?>

    <form action="<?= esc($action) ?>" method="post">
        <?= csrf_field() ?>

        <div class="form-grid">
            <div class="field">
                <label for="nim">NIM <span class="required">*</span></label>
                <input id="nim" name="nim" type="number" min="1" max="2147483647" value="<?= esc(old('nim', $mahasiswa['nim'] ?? '')) ?>" <?= $isEdit ? 'readonly' : 'required' ?>>
                <?php if ($isEdit): ?><small class="field-hint">NIM tidak dapat diubah.</small><?php endif ?>
            </div>
            <div class="field">
                <label for="nama_mahasiswa">Nama mahasiswa <span class="required">*</span></label>
                <input id="nama_mahasiswa" name="nama_mahasiswa" type="text" maxlength="255" value="<?= esc(old('nama_mahasiswa', $mahasiswa['nama_mahasiswa'] ?? '')) ?>" required>
            </div>
            <div class="field">
                <label for="kelas">Kelas <span class="required">*</span></label>
                <input id="kelas" name="kelas" type="text" maxlength="10" value="<?= esc(old('kelas', $mahasiswa['kelas'] ?? '1A')) ?>" required>
            </div>
            <div class="field">
                <label for="prodi">Program studi <span class="required">*</span></label>
                <input id="prodi" name="prodi" type="text" maxlength="255" value="<?= esc(old('prodi', $mahasiswa['prodi'] ?? '')) ?>" required>
            </div>
            <div class="field">
                <label for="keterangan">Keterangan <span class="required">*</span></label>
                <input id="keterangan" name="keterangan" type="text" maxlength="255" value="<?= esc(old('keterangan', $mahasiswa['keterangan'] ?? 'Aktif')) ?>" required>
            </div>
            <div class="field">
                <label for="id_matkul">ID mata kuliah <span class="required">*</span></label>
                <input id="id_matkul" name="id_matkul" type="text" maxlength="15" value="<?= esc(old('id_matkul', $mahasiswa['id_matkul'] ?? '')) ?>" required>
            </div>
        </div>

        <div class="form-actions">
            <a class="button button-light" href="<?= site_url('mahasiswa') ?>">Batal</a>
            <button class="button button-primary" type="submit"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Mahasiswa' ?></button>
        </div>
    </form>
</section>
<?= $this->endSection() ?>
