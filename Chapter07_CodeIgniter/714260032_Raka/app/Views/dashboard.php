<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="dashboard shell">
    <div class="dashboard-heading">
        <div>
            <p class="eyebrow"><span class="status-dot"></span> RUANG KERJA TAMIH</p>
            <h1>Ringkasan operasional</h1>
            <p>Selamat datang, <?= esc(session()->get('user_name')) ?>. Berikut data peralatan yang tersimpan.</p>
        </div>
        <span class="date-chip"><?= esc(date('d M Y')) ?></span>
    </div>

    <div class="metric-grid">
        <article class="metric-card">
            <span class="metric-label">CATATAN PERALATAN</span>
            <strong><?= number_format(count($records)) ?></strong>
            <span>baris data di database kapal</span>
        </article>
        <article class="metric-card metric-accent">
            <span class="metric-label">TOTAL JAM STOP</span>
            <strong><?= number_format((int) $totalHours) ?></strong>
            <span>jam tercatat</span>
        </article>
        <article class="metric-card">
            <span class="metric-label">SUMBER DATA</span>
            <strong class="metric-word">tamih</strong>
            <span>database terhubung</span>
        </article>
    </div>

    <section class="data-card">
        <div class="data-heading">
            <div>
                <p class="eyebrow">DATA DATABASE</p>
                <h2>Peralatan kapal</h2>
            </div>
            <span class="record-count"><?= number_format(count($records)) ?> catatan</span>
        </div>
        <?php if ($records === []): ?>
            <div class="empty-state">
                <span class="empty-icon">—</span>
                <h3>Belum ada catatan</h3>
                <p>Belum ada data pada tabel kapal di database TAMIH.</p>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nomor KIP</th>
                            <th>Peralatan</th>
                            <th>Keterangan</th>
                            <th class="number-cell">Jam stop</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($records as $record): ?>
                            <tr>
                                <td><span class="kip-badge"><?= esc($record['nomor_kip']) ?></span></td>
                                <td class="equipment-cell"><?= esc($record['equipment']) ?></td>
                                <td><?= esc($record['keterangan']) ?></td>
                                <td class="number-cell"><?= number_format((int) $record['jam_stop']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</section>
<?= $this->endSection() ?>
