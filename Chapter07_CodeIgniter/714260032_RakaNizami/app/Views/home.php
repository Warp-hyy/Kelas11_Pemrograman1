<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="hero shell">
    <div class="hero-copy">
        <p class="eyebrow"><span class="status-dot"></span> SISTEM MONITORING OPERASIONAL</p>
        <h1>Operasional kapal,<br><span>lebih terukur.</span></h1>
        <p class="hero-description">
            Satu tempat untuk memantau catatan KIP, peralatan, keterangan, dan jam stop
            agar informasi operasional lebih mudah ditinjau.
        </p>
        <div class="hero-actions">
            <a class="button button-primary" href="<?= site_url(session()->has('user_id') ? 'dashboard' : 'login') ?>">
                <?= session()->has('user_id') ? 'Buka dashboard' : 'Masuk ke sistem' ?>
                <span aria-hidden="true">&rarr;</span>
            </a>
            <?php if ($setupAvailable): ?>
                <a class="button button-secondary" href="<?= site_url('setup') ?>">Buat akun awal</a>
            <?php endif; ?>
        </div>
        <div class="hero-note">
            <span class="note-icon">✓</span>
            Data operasional tersimpan langsung di database TAMIH.
        </div>
    </div>

    <div class="hero-panel" aria-label="Ringkasan data TAMIH">
        <div class="panel-topline">
            <span class="panel-label">RINGKASAN SISTEM</span>
            <span class="live-indicator"><span></span> TERHUBUNG</span>
        </div>
        <div class="panel-orbit orbit-one"></div>
        <div class="panel-orbit orbit-two"></div>
        <div class="ship-symbol" aria-hidden="true">
            <span class="ship-sun"></span>
            <span class="ship-hull"></span>
            <span class="ship-wave wave-one"></span>
            <span class="ship-wave wave-two"></span>
        </div>
        <div class="panel-stat">
            <span class="stat-caption">CATATAN PERALATAN</span>
            <strong><?= number_format((int) $recordCount) ?></strong>
            <span class="stat-footnote">tercatat di database</span>
        </div>
        <div class="panel-footer">
            <span>Database</span>
            <strong>tamih</strong>
            <span class="database-status">Aktif</span>
        </div>
    </div>
</section>

<section class="features shell">
    <div class="section-heading">
        <p class="eyebrow">RUANG KERJA ANDA</p>
        <h2>Informasi penting,<br>lebih mudah ditemukan.</h2>
    </div>
    <div class="feature-grid">
        <article class="feature-card">
            <span class="feature-number">01</span>
            <h3>Data terpusat</h3>
            <p>Catatan peralatan kapal disajikan dari satu sumber data yang sama.</p>
        </article>
        <article class="feature-card">
            <span class="feature-number">02</span>
            <h3>Ringkasan jelas</h3>
            <p>Tinjau nomor KIP, keterangan, dan jam stop dalam tampilan yang rapi.</p>
        </article>
        <article class="feature-card">
            <span class="feature-number">03</span>
            <h3>Akses terlindungi</h3>
            <p>Masuk dengan akun pribadi; kata sandi disimpan dalam bentuk hash.</p>
        </article>
    </div>
</section>
<?= $this->endSection() ?>
