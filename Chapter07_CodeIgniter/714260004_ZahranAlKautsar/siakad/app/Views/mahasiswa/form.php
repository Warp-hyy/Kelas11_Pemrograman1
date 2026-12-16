<?php
$isEdit = $student !== null;
$value = static function (string $field, string $column = '') use ($student): string {
    return old($field, $student[$column !== '' ? $column : $field] ?? '');
};
?>
<div class="page-heading">
    <div>
        <p class="eyebrow">Sistem Informasi Akademik</p>
        <h1><?= $isEdit ? 'Edit Mahasiswa' : 'Tambah Mahasiswa' ?></h1>
        <p class="subtitle"><?= $isEdit ? 'Perbarui informasi mahasiswa.' : 'Isi informasi untuk menambahkan data mahasiswa.' ?></p>
    </div>
    <a class="button button-secondary" href="<?= site_url('mahasiswa') ?>">← Kembali</a>
</div>

<?php if ($errors !== []): ?>
    <div class="error-list">
        <strong>Periksa kembali isian berikut:</strong>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach ?>
        </ul>
    </div>
<?php endif ?>

<section class="card form-card">
    <form method="post" action="<?= $isEdit ? site_url('mahasiswa/' . $student['nim'] . '/update') : site_url('mahasiswa') ?>">
        <?= csrf_field() ?>
        <div class="form-grid">
            <div class="field">
                <label for="nim">NIM</label>
                <input id="nim" name="nim" type="number" min="1" max="2147483647" value="<?= esc($value('nim'), 'attr') ?>" required <?= $isEdit ? 'readonly' : '' ?>>
                <?php if (isset($errors['nim'])): ?><span class="field-error"><?= esc($errors['nim']) ?></span><?php endif ?>
            </div>
            <div class="field">
                <label for="nama_mahasiswa">Nama mahasiswa</label>
                <input id="nama_mahasiswa" name="nama_mahasiswa" type="text" maxlength="200" value="<?= esc($value('nama_mahasiswa', 'nama mahasiswa'), 'attr') ?>" required>
                <?php if (isset($errors['nama_mahasiswa'])): ?><span class="field-error"><?= esc($errors['nama_mahasiswa']) ?></span><?php endif ?>
            </div>
            <div class="field">
                <label for="id_matkul">ID mata kuliah</label>
                <input id="id_matkul" name="id_matkul" type="text" maxlength="30" value="<?= esc($value('id_matkul', 'id matkul'), 'attr') ?>" required>
                <?php if (isset($errors['id_matkul'])): ?><span class="field-error"><?= esc($errors['id_matkul']) ?></span><?php endif ?>
            </div>
            <div class="field">
                <label for="kelas">Kelas</label>
                <input id="kelas" name="kelas" type="number" min="1" max="2147483647" value="<?= esc($value('kelas'), 'attr') ?>" required>
                <?php if (isset($errors['kelas'])): ?><span class="field-error"><?= esc($errors['kelas']) ?></span><?php endif ?>
            </div>
            <div class="field field-wide">
                <label for="keterangan">Keterangan</label>
                <input id="keterangan" name="keterangan" type="text" maxlength="200" value="<?= esc($value('keterangan'), 'attr') ?>">
                <?php if (isset($errors['keterangan'])): ?><span class="field-error"><?= esc($errors['keterangan']) ?></span><?php endif ?>
            </div>
            <div class="field field-wide">
                <label for="pwd">Password</label>
                <input id="pwd" name="pwd" type="password" maxlength="30" autocomplete="new-password" <?= $isEdit ? '' : 'required' ?>>
                <small><?= $isEdit ? 'Kosongkan jika tidak ingin mengubah password.' : 'Maksimal 30 karakter sesuai struktur database.' ?> Password tidak ditampilkan pada daftar mahasiswa.</small>
                <?php if (isset($errors['pwd'])): ?><span class="field-error"><?= esc($errors['pwd']) ?></span><?php endif ?>
            </div>
        </div>
        <div class="form-actions">
            <a class="button button-secondary" href="<?= site_url('mahasiswa') ?>">Batal</a>
            <button class="button" type="submit"><?= $isEdit ? 'Simpan perubahan' : 'Simpan mahasiswa' ?></button>
        </div>
    </form>
</section>
