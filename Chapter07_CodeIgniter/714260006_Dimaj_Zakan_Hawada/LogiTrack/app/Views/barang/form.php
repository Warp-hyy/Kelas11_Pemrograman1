<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?> - LogiTrack</title>
    <style>
        :root {
            --primary:#2563eb;
            --primary-dark:#1d4ed8;
            --navy:#0f172a;
            --muted:#64748b;
            --line:#e2e8f0;
            --danger:#dc2626;
        }
        * { box-sizing:border-box; }
        body { margin:0; background:#f1f5f9; color:var(--navy); font-family:Arial,sans-serif; }
        header { background:var(--navy); color:#fff; padding:22px 0; box-shadow:0 4px 14px rgba(15,23,42,.18); }
        .wrap { max-width:760px; margin:auto; padding:0 24px; }
        .brand { display:flex; align-items:center; gap:13px; }
        .brand-mark { display:grid; place-items:center; width:42px; height:42px; border-radius:11px; background:#2563eb; font-size:20px; font-weight:800; }
        header h1 { margin:0; font-size:25px; }
        header p { margin:4px 0 0; color:#94a3b8; font-size:14px; }
        .card { background:#fff; border:1px solid var(--line); border-radius:16px; box-shadow:0 10px 30px rgba(15,23,42,.07); margin-top:28px; padding:28px; }
        .form-heading { margin-bottom:24px; padding-bottom:18px; border-bottom:1px solid var(--line); }
        .form-heading h2 { margin:0 0 6px; font-size:20px; }
        .form-heading p { margin:0; color:var(--muted); font-size:14px; }
        .grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
        .full { grid-column:1/-1; }
        label { display:block; margin-bottom:8px; font-weight:700; font-size:14px; }
        input, textarea { width:100%; padding:11px 13px; border:1px solid #cbd5e1; border-radius:9px; font:inherit; background:#fff; }
        input:focus, textarea:focus { outline:3px solid #bfdbfe; border-color:var(--primary); }
        textarea { min-height:100px; resize:vertical; }
        .error { color:var(--danger); font-size:13px; margin:6px 0 0; }
        .actions { display:flex; gap:10px; justify-content:flex-end; margin-top:28px; padding-top:20px; border-top:1px solid var(--line); }
        .btn { display:inline-flex; align-items:center; justify-content:center; padding:11px 17px; border:0; border-radius:9px; background:var(--primary); color:#fff; text-decoration:none; font-weight:700; cursor:pointer; transition:background .15s ease,transform .15s ease; }
        .btn:hover { background:var(--primary-dark); transform:translateY(-1px); }
        .btn.secondary { background:#e2e8f0; color:#334155; }
        .btn.secondary:hover { background:#cbd5e1; }
        @media (max-width:620px) {
            .card { padding:22px; }
            .grid { grid-template-columns:1fr; gap:17px; }
            .full { grid-column:auto; }
            .actions { flex-direction:column-reverse; }
            .btn { width:100%; }
        }
    </style>
</head>
<body>
<header>
    <div class="wrap">
        <div class="brand">
            <div class="brand-mark" aria-hidden="true">L</div>
            <div><h1>LogiTrack</h1><p>Manajemen data barang</p></div>
        </div>
    </div>
</header>
<main class="wrap">
    <section class="card">
        <?php
        $isEdit = $barang !== null;
        $action = $isEdit ? site_url('barang/' . $barang['id']) : site_url('barang');
        $old = session()->getFlashdata('_ci_old_input') ?? [];
        ?>
        <div class="form-heading">
            <h2><?= esc($title) ?></h2>
            <p>Isi data barang dengan lengkap dan benar.</p>
        </div>
        <form method="post" action="<?= $action ?>">
            <?= csrf_field() ?>
            <div class="grid">
                <div>
                    <label for="kode">Kode Barang *</label>
                    <input id="kode" name="kode" value="<?= esc($old['kode'] ?? $barang['kode'] ?? '') ?>" required>
                    <?php if (isset($errors['kode'])): ?><p class="error"><?= esc($errors['kode']) ?></p><?php endif ?>
                </div>
                <div>
                    <label for="nama">Nama Barang *</label>
                    <input id="nama" name="nama" value="<?= esc($old['nama'] ?? $barang['nama'] ?? '') ?>" required>
                    <?php if (isset($errors['nama'])): ?><p class="error"><?= esc($errors['nama']) ?></p><?php endif ?>
                </div>
                <div>
                    <label for="kategori">Kategori *</label>
                    <input id="kategori" name="kategori" value="<?= esc($old['kategori'] ?? $barang['kategori'] ?? '') ?>" required>
                    <?php if (isset($errors['kategori'])): ?><p class="error"><?= esc($errors['kategori']) ?></p><?php endif ?>
                </div>
                <div>
                    <label for="stok">Stok *</label>
                    <input id="stok" name="stok" type="number" min="0" value="<?= esc($old['stok'] ?? $barang['stok'] ?? '0') ?>" required>
                    <?php if (isset($errors['stok'])): ?><p class="error"><?= esc($errors['stok']) ?></p><?php endif ?>
                </div>
                <div>
                    <label for="satuan">Satuan *</label>
                    <input id="satuan" name="satuan" value="<?= esc($old['satuan'] ?? $barang['satuan'] ?? '') ?>" placeholder="pcs, box, kg..." required>
                    <?php if (isset($errors['satuan'])): ?><p class="error"><?= esc($errors['satuan']) ?></p><?php endif ?>
                </div>
                <div>
                    <label for="harga">Harga (Rp) *</label>
                    <input id="harga" name="harga" type="number" min="0" step="0.01" value="<?= esc($old['harga'] ?? $barang['harga'] ?? '0') ?>" required>
                    <?php if (isset($errors['harga'])): ?><p class="error"><?= esc($errors['harga']) ?></p><?php endif ?>
                </div>
                <div class="full">
                    <label for="deskripsi">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi"><?= esc($old['deskripsi'] ?? $barang['deskripsi'] ?? '') ?></textarea>
                </div>
            </div>
            <div class="actions">
                <a class="btn secondary" href="<?= site_url('barang') ?>">Batal</a>
                <button class="btn" type="submit"><?= $isEdit ? 'Simpan Perubahan' : 'Tambah Barang' ?></button>
            </div>
        </form>
    </section>
</main>
</body>
</html>
