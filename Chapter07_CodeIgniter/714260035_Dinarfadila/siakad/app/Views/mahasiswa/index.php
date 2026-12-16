<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mahasiswa | SIAKAD</title>
    <link rel="stylesheet" href="<?= base_url('css/mahasiswa.css') ?>">
</head>
<body>
    <main class="page-shell">
        <header class="topbar">
            <a class="brand" href="<?= site_url('/') ?>">
                <span class="brand-mark">S</span>
                <span><strong>SIAKAD</strong><small>Panel akademik</small></span>
            </a>
            <div class="topbar-account">
                <span><?= esc(session()->get('auth_user_name')) ?></span>
                <form method="post" action="<?= site_url('logout') ?>">
                    <?= csrf_field() ?>
                    <button class="logout-button" type="submit">Keluar</button>
                </form>
            </div>
        </header>

        <section class="page-heading">
            <div>
                <p class="eyebrow">MANAJEMEN AKADEMIK</p>
                <h1>Data Mahasiswa</h1>
                <p class="subtitle">Kelola informasi mahasiswa dalam satu tempat.</p>
            </div>
            <a class="button button-primary" href="<?= site_url('mahasiswa/new') ?>">
                <span aria-hidden="true">+</span> Tambah mahasiswa
            </a>
        </section>

        <?php if ($success = session()->getFlashdata('success')): ?>
            <div class="alert alert-success" role="status"><?= esc($success) ?></div>
        <?php endif ?>
        <?php if ($error = session()->getFlashdata('error')): ?>
            <div class="alert alert-error" role="alert"><?= esc($error) ?></div>
        <?php endif ?>

        <section class="summary-card">
            <span class="summary-icon" aria-hidden="true">▤</span>
            <div>
                <p>Total mahasiswa</p>
                <strong><?= number_format($totalMahasiswa, 0, ',', '.') ?></strong>
            </div>
            <span class="summary-note">Terdaftar di sistem</span>
        </section>

        <section class="content-card">
            <div class="card-heading">
                <div>
                    <h2>Daftar mahasiswa</h2>
                    <p>Data mahasiswa yang tersimpan di database.</p>
                </div>
                <form class="search-form" method="get" action="<?= site_url('mahasiswa') ?>">
                    <label class="sr-only" for="search">Cari mahasiswa</label>
                    <input id="search" type="search" name="q" value="<?= esc($keyword) ?>" placeholder="Cari nama, NIM, kelas...">
                    <button class="button button-light" type="submit">Cari</button>
                    <?php if ($keyword !== ''): ?>
                        <a class="clear-search" href="<?= site_url('mahasiswa') ?>">Reset</a>
                    <?php endif ?>
                </form>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>NIM</th>
                            <th>Nama mahasiswa</th>
                            <th>Kelas</th>
                            <th>Program studi</th>
                            <th>ID mata kuliah</th>
                            <th>Keterangan</th>
                            <th class="actions-heading">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($mahasiswa === []): ?>
                            <tr>
                                <td class="empty-state" colspan="7">
                                    <strong><?= $keyword !== '' ? 'Data tidak ditemukan' : 'Belum ada data mahasiswa' ?></strong>
                                    <span><?= $keyword !== '' ? 'Coba kata kunci pencarian lain.' : 'Tambahkan mahasiswa pertama untuk memulai.' ?></span>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($mahasiswa as $student): ?>
                                <tr>
                                    <td class="nim-cell"><?= esc($student['nim']) ?></td>
                                    <td class="name-cell"><?= esc($student['nama_mahasiswa']) ?></td>
                                    <td><span class="class-badge"><?= esc($student['kelas']) ?></span></td>
                                    <td><?= esc($student['prodi']) ?></td>
                                    <td><?= esc($student['id_matkul']) ?></td>
                                    <td><?= esc($student['keterangan']) ?></td>
                                    <td>
                                        <div class="row-actions">
                                            <a class="action-link" href="<?= site_url('mahasiswa/' . $student['nim'] . '/edit') ?>">Edit</a>
                                            <form method="post" action="<?= site_url('mahasiswa/' . $student['nim'] . '/delete') ?>" onsubmit="return confirm('Hapus data mahasiswa ini?')">
                                                <?= csrf_field() ?>
                                                <button class="action-link action-delete" type="submit">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        <?php endif ?>
                    </tbody>
                </table>
            </div>

            <?php if ($pager->getPageCount('mahasiswa') > 1): ?>
                <nav class="pagination" aria-label="Navigasi halaman">
                    <?= $pager->links('mahasiswa', 'default_full') ?>
                </nav>
            <?php endif ?>
        </section>
        <footer class="footer">SIAKAD <span>·</span> Sistem informasi akademik</footer>
    </main>
</body>
</html>
