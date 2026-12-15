<div class="page-heading">
    <div>
        <p class="eyebrow">Sistem Informasi Akademik</p>
        <h1>Data Mahasiswa</h1>
        <p class="subtitle">Kelola informasi mahasiswa yang tersimpan di database.</p>
    </div>
    <a class="button" href="<?= site_url('mahasiswa/create') ?>">Tambah mahasiswa</a>
</div>

<?php if ($message = session()->getFlashdata('success')): ?>
    <div class="notice"><?= esc($message) ?></div>
<?php endif ?>

<div class="summary">
    <div class="summary-icon">Data</div>
    <div>
        <strong><?= number_format($total) ?></strong>
        <span>Total data mahasiswa</span>
    </div>
</div>

<section class="card">
    <div class="toolbar">
        <div class="toolbar-title">Daftar mahasiswa</div>
        <form class="search" method="get" action="<?= site_url('mahasiswa') ?>">
            <input type="search" name="q" value="<?= esc($search, 'attr') ?>" placeholder="Cari NIM, nama, mata kuliah..." aria-label="Cari data mahasiswa">
            <button class="button button-secondary" type="submit">Cari</button>
        </form>
    </div>
    <?php if ($students === []): ?>
        <div class="empty">
            <strong><?= $search === '' ? 'Belum ada data mahasiswa' : 'Data tidak ditemukan' ?></strong>
            <span><?= $search === '' ? 'Tambahkan data pertama untuk mulai mengelola daftar.' : 'Coba kata kunci pencarian yang lain.' ?></span>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama mahasiswa</th>
                        <th>ID mata kuliah</th>
                        <th>Kelas</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $student): ?>
                        <tr>
                            <td class="nim"><?= esc($student['nim']) ?></td>
                            <td class="student-name"><?= esc($student['nama mahasiswa']) ?></td>
                            <td><?= esc($student['id matkul']) ?></td>
                            <td><span class="class-tag"><?= esc($student['kelas']) ?></span></td>
                            <td><?= esc($student['keterangan']) ?></td>
                            <td>
                                <div class="actions">
                                    <a class="action-link" href="<?= site_url('mahasiswa/' . $student['nim'] . '/edit') ?>">Edit</a>
                                    <form method="post" action="<?= site_url('mahasiswa/' . $student['nim'] . '/delete') ?>" onsubmit="return confirm('Hapus data mahasiswa ini?')">
                                        <?= csrf_field() ?>
                                        <button class="button button-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
        </div>
    <?php endif ?>
</section>
