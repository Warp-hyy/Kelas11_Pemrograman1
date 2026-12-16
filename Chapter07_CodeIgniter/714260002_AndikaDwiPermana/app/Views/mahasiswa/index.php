<?= $this->extend('mahasiswa/layout') ?>

<?= $this->section('content') ?>
<section class="page-heading">
    <div>
        <p class="eyebrow">DATA AKADEMIK</p>
        <h1>Data Mahasiswa</h1>
        <p class="subtitle">Daftar mahasiswa yang tersimpan untuk kelas 1A.</p>
    </div>
    <a class="button button-primary" href="<?= site_url('mahasiswa/tambah') ?>">
        <span aria-hidden="true">+</span> Tambah Mahasiswa
    </a>
</section>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
<?php endif ?>

<section class="summary-card">
    <div class="summary-icon" aria-hidden="true">M</div>
    <div>
        <p>Total mahasiswa</p>
        <strong><?= number_format($total, 0, ',', '.') ?></strong>
    </div>
    <span class="summary-caption">Data dari database kelas1a</span>
</section>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Daftar mahasiswa</h2>
            <p><?= number_format($total, 0, ',', '.') ?> mahasiswa terdaftar.</p>
        </div>
        <form class="search-form" action="<?= site_url('mahasiswa') ?>" method="get">
            <label class="sr-only" for="search">Cari mahasiswa</label>
            <input id="search" type="search" name="q" value="<?= esc($query) ?>" placeholder="Cari nama, NIM, kelas...">
            <button class="button button-light" type="submit">Cari</button>
        </form>
    </div>

    <p class="table-hint">Geser tabel ke samping untuk melihat kolom lainnya.</p>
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
                    <th class="actions-heading">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($mahasiswas === []): ?>
                    <tr>
                        <td class="empty-state" colspan="7">
                            <?= $query !== '' ? 'Tidak ada data yang cocok dengan pencarian.' : 'Belum ada data mahasiswa.' ?>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($mahasiswas as $mahasiswa): ?>
                        <tr>
                            <td class="nim"><?= esc($mahasiswa['nim']) ?></td>
                            <td class="name-cell"><?= esc($mahasiswa['nama_mahasiswa']) ?></td>
                            <td><span class="class-badge"><?= esc($mahasiswa['kelas']) ?></span></td>
                            <td><?= esc($mahasiswa['prodi']) ?></td>
                            <td><?= esc($mahasiswa['keterangan']) ?></td>
                            <td><?= esc($mahasiswa['id_matkul']) ?></td>
                            <td>
                                <div class="row-actions">
                                    <a class="action-link" href="<?= site_url('mahasiswa/' . $mahasiswa['nim'] . '/edit') ?>">Edit</a>
                                    <form action="<?= site_url('mahasiswa/' . $mahasiswa['nim'] . '/hapus') ?>" method="post" onsubmit="return confirm('Hapus data mahasiswa ini?')">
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

    <?php if ($pager->getPageCount() > 1): ?>
        <div class="pagination"><?= $pager->links() ?></div>
    <?php endif ?>
</section>
<?= $this->endSection() ?>
