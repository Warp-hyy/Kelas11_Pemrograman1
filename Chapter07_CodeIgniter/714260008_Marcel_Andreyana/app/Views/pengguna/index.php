<?= $this->extend('layouts/crud') ?>

<?= $this->section('content') ?>
<section class="page-heading">
    <div>
        <p class="eyebrow">MANAJEMEN DATA</p>
        <h1>Data Pengguna</h1>
        <p class="subtitle">Kelola akun pengguna Bobobox.</p>
    </div>
    <a class="button primary" href="<?= site_url('pengguna/tambah') ?>">＋ Tambah pengguna</a>
</section>

<section class="panel">
    <div class="panel-heading">
        <div>
            <h2>Daftar pengguna</h2>
            <p>Data ditampilkan 15 pengguna per halaman.</p>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama pengguna</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>ID kamar</th>
                    <th>ID transaksi</th>
                    <th>ID scan</th>
                    <th class="actions-heading">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($rows === []): ?>
                    <tr><td class="empty" colspan="8">Belum ada data pengguna.</td></tr>
                <?php else: ?>
                    <?php foreach ($rows as $row): ?>
                        <tr>
                            <td class="muted"><?= esc($row['id_pengguna']) ?></td>
                            <td class="name-cell"><?= esc($row['nama_pengguna']) ?></td>
                            <td><?= esc($row['email']) ?></td>
                            <td><span class="role-badge"><?= esc($row['role']) ?></span></td>
                            <td><?= esc($row['id_kamar']) ?></td>
                            <td><?= esc($row['id_transaksi']) ?></td>
                            <td><?= esc($row['id_scan']) ?></td>
                            <td class="actions">
                                <a class="button small secondary" href="<?= site_url('pengguna/' . $row['id_pengguna'] . '/ubah') ?>">Ubah</a>
                                <form method="post" action="<?= site_url('pengguna/' . $row['id_pengguna'] . '/hapus') ?>" onsubmit="return confirm('Hapus pengguna ini?')">
                                    <?= csrf_field() ?>
                                    <button class="button small danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php endif ?>
            </tbody>
        </table>
    </div>

    <div class="pagination"><?= $pager->links() ?></div>
</section>
<?= $this->endSection() ?>
