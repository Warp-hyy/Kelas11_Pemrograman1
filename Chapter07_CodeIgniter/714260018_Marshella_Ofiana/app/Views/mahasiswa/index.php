<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa | SIAKAD</title>
    <style {csp-style-nonce}>
        :root {
            --ink: #173a35;
            --muted: #71817c;
            --paper: #f3f6f2;
            --white: #fff;
            --line: #e1e9e3;
            --green: #237b63;
            --green-dark: #155947;
            --lime: #d3e56b;
            --coral: #d65f4e;
            --blue: #477a9f;
            --shadow: 0 18px 50px rgba(20, 52, 45, .16);
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--paper);
            color: var(--ink);
            font-family: "Trebuchet MS", "Segoe UI", sans-serif;
            font-size: 14px;
            -webkit-font-smoothing: antialiased;
        }
        button, input { font: inherit; }
        button, a { -webkit-tap-highlight-color: transparent; }
        .shell { min-height: 100vh; display: grid; grid-template-columns: 248px minmax(0, 1fr); }
        .sidebar { background: var(--ink); color: #e9f2ec; display: flex; flex-direction: column; padding: 28px 18px 20px; }
        .brand { display: flex; align-items: center; gap: 12px; padding: 0 10px 32px; }
        .brand-mark { width: 38px; height: 38px; display: grid; place-items: center; background: var(--lime); color: var(--ink); font-family: Georgia, serif; font-size: 19px; font-weight: 700; border-radius: 11px 11px 11px 3px; }
        .brand-name { font-family: Georgia, serif; font-size: 20px; line-height: 1; }
        .brand-sub { margin-top: 5px; color: #a9beb4; font-size: 10px; text-transform: uppercase; }
        .nav-label { padding: 0 12px 10px; color: #91aaa0; font-size: 10px; font-weight: 700; text-transform: uppercase; }
        .nav-link { display: flex; align-items: center; gap: 12px; min-height: 44px; padding: 0 12px; color: #d8e5de; text-decoration: none; border-radius: 7px; font-size: 13px; }
        .nav-link.active { background: #2b5148; color: #fff; }
        .nav-icon { display: grid; place-items: center; width: 22px; color: var(--lime); font-size: 17px; }
        .sidebar-foot { margin-top: auto; padding: 18px 12px 4px; color: #a9beb4; font-size: 11px; line-height: 1.6; border-top: 1px solid #34554d; }
        .main { min-width: 0; padding: 28px clamp(20px, 4vw, 58px) 48px; }
        .topline { display: flex; justify-content: space-between; align-items: center; gap: 18px; margin-bottom: 36px; }
        .top-actions { display: flex; align-items: center; justify-content: flex-end; flex-wrap: wrap; gap: 12px; }
        .user-name { color: var(--muted); font-size: 11px; }
        .logout { border: 0; background: transparent; color: var(--green-dark); font: 700 11px "Trebuchet MS", sans-serif; cursor: pointer; }
        .crumb { color: var(--muted); font-size: 12px; }
        .crumb strong { color: var(--ink); font-weight: 600; }
        .local-tag { color: var(--green-dark); background: #e3eee6; padding: 7px 10px; border-radius: 4px; font-size: 11px; font-weight: 700; }
        .heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 20px; margin-bottom: 26px; }
        h1 { margin: 0; font-family: Georgia, serif; font-size: clamp(29px, 3vw, 38px); font-weight: 400; line-height: 1.12; }
        .subtitle { margin: 8px 0 0; color: var(--muted); font-size: 13px; }
        .button { min-height: 40px; display: inline-flex; align-items: center; justify-content: center; gap: 9px; border: 0; border-radius: 5px; padding: 0 15px; background: var(--green); color: #fff; font-weight: 700; text-decoration: none; cursor: pointer; transition: background .16s ease, transform .16s ease; }
        .button:hover { background: var(--green-dark); transform: translateY(-1px); }
        .button.secondary { background: #e8efea; color: var(--ink); }
        .button.secondary:hover { background: #dce8df; }
        .button.danger { min-height: 32px; background: transparent; color: var(--coral); padding: 0 8px; }
        .button.danger:hover { background: #fbefec; transform: none; }
        .button.edit { min-height: 32px; background: transparent; color: var(--blue); padding: 0 8px; }
        .button.edit:hover { background: #edf4f8; transform: none; }
        .plus { font-size: 19px; line-height: 1; font-weight: 400; }
        .stats { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); margin-bottom: 24px; background: var(--white); border: 1px solid var(--line); border-radius: 7px; }
        .stat { min-height: 82px; padding: 17px 20px; border-right: 1px solid var(--line); }
        .stat:last-child { border-right: 0; }
        .stat-label { color: var(--muted); font-size: 11px; }
        .stat-value { margin-top: 8px; font-family: Georgia, serif; font-size: 24px; line-height: 1; }
        .stat-note { margin-left: 6px; color: var(--muted); font-family: "Trebuchet MS", sans-serif; font-size: 11px; }
        .notice { margin: 0 0 18px; padding: 12px 15px; border-radius: 5px; font-size: 12px; line-height: 1.5; }
        .notice.warning { background: #fff7dd; border-left: 3px solid #e0b849; color: #695620; }
        .notice.success { background: #e7f3eb; border-left: 3px solid var(--green); color: var(--green-dark); }
        .notice.error { background: #fbefec; border-left: 3px solid var(--coral); color: #8c3d32; }
        .data-panel { background: var(--white); border: 1px solid var(--line); border-radius: 7px; overflow: hidden; }
        .panel-head { display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 17px 20px; border-bottom: 1px solid var(--line); }
        .panel-title { font-family: Georgia, serif; font-size: 18px; }
        .panel-meta { margin-top: 4px; color: var(--muted); font-size: 11px; }
        .search { display: flex; gap: 8px; width: min(100%, 340px); }
        .search input, .field input { width: 100%; min-width: 0; min-height: 39px; padding: 0 11px; border: 1px solid #d5e0d8; border-radius: 4px; background: #fff; color: var(--ink); outline: none; }
        .search input:focus, .field input:focus { border-color: var(--green); box-shadow: 0 0 0 3px rgba(35, 123, 99, .12); }
        .search .button { min-height: 39px; padding: 0 12px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; white-space: nowrap; }
        th { padding: 12px 15px; background: #f7faf7; color: #74837b; font-size: 10px; font-weight: 700; text-transform: uppercase; }
        td { padding: 14px 15px; border-top: 1px solid #edf1ed; color: #40564f; font-size: 12px; }
        tbody tr:hover { background: #fafcf9; }
        .nim, .student-name { color: var(--ink); font-weight: 700; }
        .class-chip { display: inline-block; padding: 5px 8px; background: #edf4e2; color: #4b6528; border-radius: 3px; font-size: 11px; }
        .actions { display: flex; align-items: center; gap: 5px; }
        .inline-form { display: inline-flex; margin: 0; }
        .empty { padding: 50px 20px; text-align: center; color: var(--muted); }
        .empty strong { display: block; margin-bottom: 7px; color: var(--ink); font-family: Georgia, serif; font-size: 19px; font-weight: 400; }
        .panel-foot { padding: 13px 20px; border-top: 1px solid var(--line); color: var(--muted); font-size: 11px; }
        dialog { width: min(560px, calc(100vw - 28px)); max-height: min(90vh, 760px); padding: 0; border: 0; border-radius: 8px; color: var(--ink); box-shadow: var(--shadow); }
        dialog::backdrop { background: rgba(15, 36, 32, .48); backdrop-filter: blur(2px); }
        .dialog-head { display: flex; align-items: flex-start; justify-content: space-between; gap: 18px; padding: 22px 24px 18px; border-bottom: 1px solid var(--line); }
        .dialog-head h2 { margin: 0; font-family: Georgia, serif; font-size: 23px; font-weight: 400; }
        .dialog-head p { margin: 6px 0 0; color: var(--muted); font-size: 12px; }
        .close-button { width: 34px; height: 34px; border: 0; border-radius: 50%; background: #eef3ef; color: var(--ink); font-size: 20px; cursor: pointer; }
        .form-body { padding: 20px 24px 22px; }
        .fields { display: grid; grid-template-columns: 1fr 1fr; gap: 15px 14px; }
        .field { display: flex; flex-direction: column; gap: 7px; }
        .field.full { grid-column: 1 / -1; }
        .field label { color: #53665e; font-size: 11px; font-weight: 700; }
        .field-error { color: var(--coral); font-size: 11px; }
        .form-actions { display: flex; justify-content: flex-end; gap: 9px; margin-top: 23px; padding-top: 17px; border-top: 1px solid var(--line); }
        .footnote { margin-top: 17px; color: var(--muted); font-size: 11px; line-height: 1.5; }
        @media (max-width: 860px) {
            .shell { grid-template-columns: 72px minmax(0, 1fr); }
            .sidebar { align-items: center; padding-inline: 10px; }
            .brand { padding: 0 0 30px; }
            .brand-copy, .nav-label, .nav-text, .sidebar-foot { display: none; }
            .nav-link { justify-content: center; width: 48px; padding: 0; }
        }
        @media (max-width: 600px) {
            .shell { display: block; }
            .sidebar { position: sticky; z-index: 4; top: 0; height: 58px; flex-direction: row; justify-content: space-between; padding: 9px 14px; }
            .brand { padding: 0; }
            .brand-mark { width: 36px; height: 36px; }
            .brand-copy { display: block; }
            .brand-name { font-size: 17px; }
            .brand-sub, .nav-label, .sidebar-foot { display: none; }
            .nav-link { width: auto; min-height: 38px; padding: 0 10px; }
            .nav-text { display: inline; font-size: 11px; }
            .main { padding: 20px 14px 35px; }
            .topline { margin-bottom: 25px; }
            .top-actions { gap: 7px; }
            .local-tag { display: none; }
            .user-name { max-width: 90px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
            .heading { align-items: flex-start; }
            .heading .button { flex: 0 0 auto; padding-inline: 11px; }
            .stats { grid-template-columns: 1fr 1fr; }
            .stat { min-height: 72px; padding: 13px 14px; }
            .stat:nth-child(2) { border-right: 0; }
            .stat:last-child { display: none; }
            .panel-head { align-items: stretch; flex-direction: column; padding: 15px; }
            .search { width: 100%; }
            .fields { grid-template-columns: 1fr; }
            .field.full { grid-column: auto; }
            .dialog-head, .form-body { padding-inline: 18px; }
        }
    </style>
</head>
<body>
<?php $authUser = session()->get('auth_user'); ?>
<div class="shell">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-mark">S</div>
            <div class="brand-copy">
                <div class="brand-name">SIAKAD</div>
                <div class="brand-sub">Akademik kampus</div>
            </div>
        </div>
        <div class="nav-label">Akademik</div>
        <a class="nav-link" href="<?= esc(site_url('dashboard'), 'attr') ?>">
            <span class="nav-icon" aria-hidden="true">⌂</span>
            <span class="nav-text">Beranda</span>
        </a>
        <a class="nav-link active" href="<?= esc(site_url('mahasiswa'), 'attr') ?>" aria-current="page">
            <span class="nav-icon" aria-hidden="true">▤</span>
            <span class="nav-text">Data mahasiswa</span>
        </a>
        <?php if (($authUser['role'] ?? '') === 'admin'): ?>
        <div class="nav-label" style="margin-top: 20px">Administrasi</div>
        <a class="nav-link" href="<?= esc(site_url('users'), 'attr') ?>"><span class="nav-icon" aria-hidden="true">♙</span><span class="nav-text">Pengguna</span></a>
        <?php endif ?>
        <div class="sidebar-foot">Sistem informasi akademik<br>Database lokal · siakad</div>
    </aside>

    <main class="main">
        <div class="topline">
            <div class="crumb">SIAKAD <span aria-hidden="true">/</span> <strong>Data akademik</strong></div>
            <div class="top-actions"><div class="local-tag">DATABASE LOKAL</div><span class="user-name"><?= esc($authUser['name'] ?? '') ?></span><form method="post" action="<?= esc(site_url('logout'), 'attr') ?>"><?= csrf_field() ?><button class="logout" type="submit">Keluar</button></form></div>
        </div>

        <section class="heading">
            <div>
                <h1>Data mahasiswa</h1>
                <p class="subtitle">Kelola identitas dan informasi perkuliahan mahasiswa.</p>
            </div>
            <button class="button" type="button" id="open-create"><span class="plus" aria-hidden="true">+</span> Tambah mahasiswa</button>
        </section>

        <section class="stats" aria-label="Ringkasan data">
            <div class="stat"><div class="stat-label">Total mahasiswa</div><div class="stat-value"><?= number_format($total, 0, ',', '.') ?></div></div>
            <div class="stat"><div class="stat-label">Ditampilkan</div><div class="stat-value"><?= number_format(count($rows), 0, ',', '.') ?><span class="stat-note">baris</span></div></div>
            <div class="stat"><div class="stat-label">Sumber data</div><div class="stat-value">MySQL<span class="stat-note">siakad</span></div></div>
        </section>

        <?php if ($message): ?>
            <div class="notice success" role="status"><?= esc($message) ?></div>
        <?php endif ?>
        <?php if ($error): ?>
            <div class="notice error" role="alert"><?= esc($error) ?></div>
        <?php endif ?>
        <div class="notice warning">Tabel ini belum memiliki primary key. Perubahan dan penghapusan akan mencocokkan seluruh nilai baris dan membatasi aksi ke satu baris.</div>

        <section class="data-panel" aria-labelledby="table-title">
            <div class="panel-head">
                <div>
                    <div class="panel-title" id="table-title">Daftar mahasiswa</div>
                    <div class="panel-meta">Tabel <strong>mahasiswa</strong> · database <strong>siakad</strong></div>
                </div>
                <form class="search" method="get" action="<?= esc(site_url('mahasiswa'), 'attr') ?>" role="search">
                    <input type="search" name="q" value="<?= esc($search, 'attr') ?>" placeholder="Cari NIM, nama, kelas..." aria-label="Cari data mahasiswa">
                    <button class="button secondary" type="submit">Cari</button>
                </form>
            </div>
            <?php if ($rows === []): ?>
                <div class="empty"><strong><?= $search === '' ? 'Belum ada data mahasiswa' : 'Data tidak ditemukan' ?></strong><?= $search === '' ? 'Tambahkan data pertama untuk mulai mengisi daftar.' : 'Coba kata kunci lain atau hapus pencarian.' ?></div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                        <tr>
                            <th>NIM</th>
                            <th>Nama mahasiswa</th>
                            <th>Kelas</th>
                            <th>Program studi</th>
                            <th>Keterangan</th>
                            <th>ID mata kuliah</th>
                            <th>Aksi</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($rows as $index => $row): ?>
                            <tr>
                                <td class="nim"><?= esc($row['nim']) ?></td>
                                <td class="student-name"><?= esc($row['nama_mahasiswa']) ?></td>
                                <td><span class="class-chip"><?= esc($row['kelas']) ?></span></td>
                                <td><?= esc($row['prodi']) ?></td>
                                <td><?= esc($row['keterangan']) ?></td>
                                <td><?= esc($row['id_matkul']) ?></td>
                                <td>
                                    <div class="actions">
                                        <button class="button edit" type="button" data-edit-row data-token="<?= esc($rowTokens[$index], 'attr') ?>" data-record="<?= esc(json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP), 'attr') ?>">Edit</button>
                                        <form class="inline-form" method="post" action="<?= esc(site_url('mahasiswa/delete'), 'attr') ?>" onsubmit="return confirm('Hapus data mahasiswa ini?')">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="row" value="<?= esc($rowTokens[$index], 'attr') ?>">
                                            <button class="button danger" type="submit">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            <?php endif ?>
            <div class="panel-foot">Menampilkan <?= number_format(count($rows), 0, ',', '.') ?> dari <?= number_format($total, 0, ',', '.') ?> data.</div>
        </section>
    </main>
</div>

<dialog id="student-dialog" aria-labelledby="dialog-title">
    <div class="dialog-head">
        <div>
            <h2 id="dialog-title"><?= ($formMode ?? 'create') === 'edit' ? 'Edit mahasiswa' : 'Tambah mahasiswa' ?></h2>
            <p id="dialog-subtitle">Isi informasi sesuai data akademik.</p>
        </div>
        <button class="close-button" type="button" id="close-dialog" aria-label="Tutup">×</button>
    </div>
    <form method="post" action="<?= esc(site_url('mahasiswa/save'), 'attr') ?>" id="student-form">
        <?= csrf_field() ?>
        <input type="hidden" name="mode" id="form-mode" value="<?= esc($formMode ?? 'create', 'attr') ?>">
        <input type="hidden" name="original_row" id="original-row" value="<?= esc($formRow ?? '', 'attr') ?>">
        <div class="form-body">
            <?php if ($errors !== []): ?>
                <div class="notice error" role="alert">Periksa kembali isian yang ditandai.</div>
            <?php endif ?>
            <div class="fields">
                <?php
                $fields = [
                    'nim' => ['NIM', 'Nomor induk mahasiswa'],
                    'nama_mahasiswa' => ['Nama mahasiswa', 'Nama lengkap'],
                    'kelas' => ['Kelas', 'Contoh: 1 A'],
                    'prodi' => ['Program studi', 'Nama program studi'],
                    'keterangan' => ['Keterangan', 'Catatan mahasiswa'],
                    'id_matkul' => ['ID mata kuliah', 'Contoh: mk001'],
                ];
                foreach ($fields as $name => [$label, $placeholder]):
                    ?>
                    <div class="field <?= $name === 'nama_mahasiswa' || $name === 'prodi' ? 'full' : '' ?>">
                        <label for="field-<?= esc($name, 'attr') ?>"><?= esc($label) ?></label>
                        <input id="field-<?= esc($name, 'attr') ?>" name="<?= esc($name, 'attr') ?>" value="<?= esc((string) (old($name) ?? ''), 'attr') ?>" placeholder="<?= esc($placeholder, 'attr') ?>" maxlength="<?= $name === 'nim' ? '10' : '50' ?>" <?= $name === 'nim' ? 'inputmode="numeric"' : '' ?> required>
                        <?php if (isset($errors[$name])): ?><span class="field-error"><?= esc($errors[$name]) ?></span><?php endif ?>
                    </div>
                <?php endforeach ?>
            </div>
            <div class="footnote">Kolom NIM tersimpan sebagai bilangan bulat pada database.</div>
            <div class="form-actions">
                <button class="button secondary" type="button" id="cancel-dialog">Batal</button>
                <button class="button" type="submit" id="submit-label"><?= ($formMode ?? 'create') === 'edit' ? 'Simpan perubahan' : 'Simpan mahasiswa' ?></button>
            </div>
        </div>
    </form>
</dialog>

<script>
    const dialog = document.getElementById('student-dialog');
    const form = document.getElementById('student-form');
    const modeInput = document.getElementById('form-mode');
    const rowInput = document.getElementById('original-row');
    const fieldNames = ['nim', 'nama_mahasiswa', 'kelas', 'prodi', 'keterangan', 'id_matkul'];

    function openCreate() {
        form.reset();
        modeInput.value = 'create';
        rowInput.value = '';
        document.getElementById('dialog-title').textContent = 'Tambah mahasiswa';
        document.getElementById('dialog-subtitle').textContent = 'Isi informasi sesuai data akademik.';
        document.getElementById('submit-label').textContent = 'Simpan mahasiswa';
        dialog.showModal();
        document.getElementById('field-nim').focus();
    }

    document.getElementById('open-create').addEventListener('click', openCreate);
    document.getElementById('close-dialog').addEventListener('click', () => dialog.close());
    document.getElementById('cancel-dialog').addEventListener('click', () => dialog.close());

    document.querySelectorAll('[data-edit-row]').forEach((button) => {
        button.addEventListener('click', () => {
            const record = JSON.parse(button.dataset.record);
            modeInput.value = 'edit';
            rowInput.value = button.dataset.token;
            fieldNames.forEach((name) => {
                document.getElementById(`field-${name}`).value = record[name] ?? '';
            });
            document.getElementById('dialog-title').textContent = 'Edit mahasiswa';
            document.getElementById('dialog-subtitle').textContent = 'Perbarui informasi mahasiswa yang dipilih.';
            document.getElementById('submit-label').textContent = 'Simpan perubahan';
            dialog.showModal();
        });
    });

    <?php if ($errors !== []): ?>
    dialog.showModal();
    <?php endif ?>
    if (new URLSearchParams(window.location.search).get('create') === '1') {
        openCreate();
    }
</script>
</body>
</html>