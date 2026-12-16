<?= $this->extend('layouts/crud') ?>

<?= $this->section('content') ?>
<?php $formTitle = $isEdit ? 'Ubah pengguna' : 'Tambah pengguna'; ?>
<section class="page-heading">
    <div>
        <p class="eyebrow">MANAJEMEN DATA</p>
        <h1><?= esc($formTitle) ?></h1>
        <p class="subtitle"><?= $isEdit ? 'Perbarui informasi akun pengguna.' : 'Masukkan informasi akun pengguna baru.' ?></p>
    </div>
    <a class="button secondary" href="<?= site_url('pengguna') ?>">Kembali ke daftar</a>
</section>

<section class="panel form-panel">
    <form method="post" action="<?= esc($action, 'attr') ?>" class="user-form">
        <?= csrf_field() ?>

        <label>
            <span>Nama pengguna</span>
            <input type="text" name="nama_pengguna" maxlength="60" required value="<?= esc(old('nama_pengguna', $pengguna['nama_pengguna'] ?? ''), 'attr') ?>">
        </label>

        <label>
            <span>Email</span>
            <input type="email" name="email" maxlength="60" required value="<?= esc(old('email', $pengguna['email'] ?? ''), 'attr') ?>">
        </label>

        <label>
            <span>Kata sandi <?= $isEdit ? '<small>(opsional)</small>' : '' ?></span>
            <input type="password" name="password" minlength="8" maxlength="72" <?= $isEdit ? '' : 'required' ?> autocomplete="new-password">
            <?php if ($isEdit): ?>
                <small class="field-help">Kosongkan jika tidak ingin mengganti kata sandi.</small>
            <?php else: ?>
                <small class="field-help">Minimal 8 karakter. Kata sandi disimpan dalam bentuk hash.</small>
            <?php endif ?>
        </label>

        <label>
            <span>Role</span>
            <input type="text" name="role" maxlength="60" required value="<?= esc(old('role', $pengguna['role'] ?? ''), 'attr') ?>">
        </label>

        <div class="form-grid">
            <label>
                <span>ID kamar</span>
                <input type="number" name="id_kamar" min="0" required value="<?= esc(old('id_kamar', $pengguna['id_kamar'] ?? '0'), 'attr') ?>">
            </label>
            <label>
                <span>ID transaksi</span>
                <input type="number" name="id_transaksi" min="0" required value="<?= esc(old('id_transaksi', $pengguna['id_transaksi'] ?? '0'), 'attr') ?>">
            </label>
            <label>
                <span>ID scan</span>
                <input type="number" name="id_scan" min="0" required value="<?= esc(old('id_scan', $pengguna['id_scan'] ?? '0'), 'attr') ?>">
            </label>
        </div>

        <div class="form-actions">
            <a class="button secondary" href="<?= site_url('pengguna') ?>">Batal</a>
            <button class="button primary" type="submit"><?= $isEdit ? 'Simpan perubahan' : 'Simpan pengguna' ?></button>
        </div>
    </form>
</section>
<?= $this->endSection() ?>
