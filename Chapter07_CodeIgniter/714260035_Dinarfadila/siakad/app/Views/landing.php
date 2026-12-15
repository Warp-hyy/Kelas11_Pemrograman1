<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SIAKAD membantu pengelolaan informasi akademik dan data mahasiswa dengan lebih mudah.">
    <title>SIAKAD | Sistem Informasi Akademik</title>
    <link rel="stylesheet" href="<?= base_url('css/mahasiswa.css') ?>">
</head>
<body class="landing-body">
    <header class="landing-header">
        <div class="landing-container landing-nav">
            <a class="brand" href="<?= site_url('/') ?>" aria-label="SIAKAD Beranda">
                <span class="brand-mark">S</span>
                <span><strong>SIAKAD</strong><small>Sistem informasi akademik</small></span>
            </a>
            <nav class="landing-links" aria-label="Navigasi utama">
                <a class="landing-nav-active" href="<?= site_url('/') ?>">Beranda</a>
                <a href="#fitur">Fitur</a>
                <a href="#tentang">Tentang</a>
            </nav>
            <a class="button button-primary landing-nav-cta" href="<?= site_url('mahasiswa') ?>">
                Buka dashboard <span aria-hidden="true">→</span>
            </a>
        </div>
    </header>

    <main>
        <section class="landing-hero">
            <div class="landing-container hero-grid">
                <div class="hero-copy">
                    <p class="landing-eyebrow"><span></span> PORTAL INFORMASI AKADEMIK</p>
                    <h1>Urusan akademik,<br>lebih <span>mudah tertata.</span></h1>
                    <p class="hero-description">
                        Kelola informasi mahasiswa dengan lebih praktis. Semua data penting tersusun rapi dan mudah diakses dalam satu sistem.
                    </p>
                    <div class="hero-actions">
                        <a class="button button-primary hero-primary" href="<?= site_url('mahasiswa') ?>">
                            Kelola data mahasiswa <span aria-hidden="true">→</span>
                        </a>
                        <a class="hero-secondary" href="#fitur">
                            Kenali fitur <span aria-hidden="true">↓</span>
                        </a>
                    </div>
                    <div class="hero-trust">
                        <span class="trust-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M12 3 19 6v5c0 4.5-3 7.7-7 10-4-2.3-7-5.5-7-10V6l7-3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <span>Data tersimpan langsung di database akademik</span>
                    </div>
                </div>

                <div class="hero-visual" aria-label="Ringkasan data SIAKAD">
                    <div class="visual-orbit orbit-one"></div>
                    <div class="visual-orbit orbit-two"></div>
                    <div class="dashboard-preview">
                        <div class="preview-top">
                            <div class="preview-brand">
                                <span class="preview-mark">S</span>
                                <span><strong>SIAKAD</strong><small>Ringkasan akademik</small></span>
                            </div>
                            <span class="live-status"><i></i> Terhubung</span>
                        </div>
                        <div class="preview-welcome">
                            <span>Selamat datang</span>
                            <strong>Data akademik Anda</strong>
                        </div>
                        <div class="preview-stat">
                            <span class="preview-stat-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none"><path d="M16 20v-1.6a3.4 3.4 0 0 0-3.4-3.4H6.4A3.4 3.4 0 0 0 3 18.4V20M9.5 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM17 11a3.5 3.5 0 0 0 0-7M21 20v-1.6a3.4 3.4 0 0 0-2.5-3.3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                            </span>
                            <span class="preview-stat-copy">
                                <small>Mahasiswa terdaftar</small>
                                <strong><?= number_format($totalMahasiswa, 0, ',', '.') ?></strong>
                            </span>
                            <span class="preview-stat-note">Data lokal</span>
                        </div>
                        <div class="preview-list-heading"><span>Kelola data</span><span>AKSES CEPAT</span></div>
                        <a class="preview-list-item" href="<?= site_url('mahasiswa') ?>">
                            <span class="preview-list-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h13A1.5 1.5 0 0 1 20 5.5v13a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13ZM8 9h8M8 13h8M8 17h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                            </span>
                            <span><strong>Data mahasiswa</strong><small>Lihat dan kelola informasi</small></span>
                            <span class="preview-arrow" aria-hidden="true">↗</span>
                        </a>
                        <div class="preview-footer"><span></span> Satu tempat untuk data yang lebih tertata</div>
                    </div>
                    <span class="floating-note note-top"><span>✦</span> Praktis &amp; terorganisasi</span>
                    <span class="floating-note note-bottom"><span class="note-check">✓</span> Siap digunakan</span>
                </div>
            </div>
            <div class="hero-bottom-line"></div>
        </section>

        <section class="landing-features" id="fitur">
            <div class="landing-container">
                <div class="section-heading">
                    <p class="landing-eyebrow">DIBUAT UNTUK KEMUDAHAN</p>
                    <h2>Fokus pada hal yang penting.</h2>
                    <p>Pengelolaan data akademik dasar, tanpa alur yang berbelit.</p>
                </div>
                <div class="feature-grid">
                    <article class="feature-card">
                        <span class="feature-icon feature-blue" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M16 20v-1.6a3.4 3.4 0 0 0-3.4-3.4H6.4A3.4 3.4 0 0 0 3 18.4V20M9.5 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM17 11a3.5 3.5 0 0 0 0-7M21 20v-1.6a3.4 3.4 0 0 0-2.5-3.3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                        </span>
                        <h3>Data mahasiswa</h3>
                        <p>Tambah, cari, perbarui, dan hapus data mahasiswa dari satu halaman.</p>
                        <a href="<?= site_url('mahasiswa') ?>">Buka pengelolaan <span aria-hidden="true">→</span></a>
                    </article>
                    <article class="feature-card">
                        <span class="feature-icon feature-violet" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M4 19V5M4 19h17M8 15l3-4 3 2 5-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><path d="M16 7h3v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <h3>Ringkasan langsung</h3>
                        <p>Lihat jumlah data mahasiswa yang tersimpan di database secara langsung.</p>
                        <span class="feature-detail"><?= number_format($totalMahasiswa, 0, ',', '.') ?> mahasiswa tercatat</span>
                    </article>
                    <article class="feature-card">
                        <span class="feature-icon feature-mint" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M12 3 19 6v5c0 4.5-3 7.7-7 10-4-2.3-7-5.5-7-10V6l7-3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                        <h3>Data lebih teratur</h3>
                        <p>Form dan validasi mengikuti struktur tabel mahasiswa yang sudah digunakan.</p>
                        <span class="feature-detail">Terhubung dengan database lokal</span>
                    </article>
                </div>
            </div>
        </section>

        <section class="landing-cta" id="tentang">
            <div class="landing-container cta-panel">
                <div class="cta-decoration cta-decoration-one"></div>
                <div class="cta-decoration cta-decoration-two"></div>
                <div class="cta-copy">
                    <p class="landing-eyebrow">MULAI DARI SINI</p>
                    <h2>Data akademik lebih rapi,<br>pengelolaan lebih sederhana.</h2>
                    <p>Masuk ke halaman pengelolaan untuk melihat dan mengatur data mahasiswa.</p>
                </div>
                <a class="button button-primary cta-button" href="<?= site_url('mahasiswa') ?>">
                    Buka data mahasiswa <span aria-hidden="true">→</span>
                </a>
            </div>
        </section>
    </main>

    <footer class="landing-footer">
        <div class="landing-container footer-inner">
            <a class="brand" href="<?= site_url('/') ?>">
                <span class="brand-mark">S</span>
                <span><strong>SIAKAD</strong><small>Sistem informasi akademik</small></span>
            </a>
            <span>© <?= date('Y') ?> SIAKAD. Data akademik dalam satu tempat.</span>
        </div>
    </footer>
</body>
</html>
