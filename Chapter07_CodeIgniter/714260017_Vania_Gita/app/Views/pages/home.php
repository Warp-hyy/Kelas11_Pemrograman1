<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Kelola pengiriman, armada, dan operasional logistik dalam satu platform.">
    <title>Lintas — Logistik dalam kendali</title>
    <link rel="stylesheet" href="<?= esc(base_url('assets/css/site.css')) ?>">
</head>
<body>
    <header class="site-header">
        <nav class="nav container" aria-label="Navigasi utama">
            <a class="brand" href="<?= esc(site_url('/')) ?>" aria-label="Lintas, beranda">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none"><path d="M4 10.5 16 4l12 6.5v11L16 28 4 21.5v-11Z" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/><path d="m10 13.5 6 3.2 6-3.2M16 17v7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </span>
                <span>lintas<span class="brand-dot">.</span></span>
            </a>
            <button class="nav-toggle" type="button" aria-label="Buka navigasi" aria-expanded="false" data-nav-toggle>
                <span></span><span></span><span></span>
            </button>
            <div class="nav-links" data-nav-menu>
                <a href="#fitur">Fitur</a>
                <a href="#cara-kerja">Cara kerja</a>
                <a href="#tentang">Tentang kami</a>
                <a class="button button-outline nav-login" href="<?= esc(site_url('login')) ?>">Masuk</a>
            </div>
        </nav>
    </header>

    <main>
        <section class="hero container">
            <div class="hero-copy">
                <span class="eyebrow"><span class="eyebrow-dot"></span> Platform operasional logistik</span>
                <h1>Pengiriman tercatat.<br><span>Armada terarah.</span></h1>
                <p class="hero-description">Kelola pesanan, kendaraan, dan perjalanan dalam satu alur kerja yang mudah dipantau.</p>
                <div class="hero-actions">
                    <a class="button button-primary" href="<?= esc(site_url('login')) ?>">Masuk ke sistem <span aria-hidden="true">→</span></a>
                    <a class="text-link" href="#fitur">Lihat fitur <span aria-hidden="true">↓</span></a>
                </div>
            </div>
            <div class="hero-visual" aria-label="Ilustrasi ringkasan pengiriman dan armada">
                <div class="visual-orbit orbit-one"></div>
                <div class="visual-orbit orbit-two"></div>
                <div class="map-grid"></div>
                <svg class="route-lines" viewBox="0 0 540 440" fill="none" aria-hidden="true">
                    <path d="M45 320c54-5 70-61 126-60 53 1 43-90 108-91 51-1 48 78 100 62 47-15 58-92 115-81" stroke="#668373" stroke-width="3" stroke-dasharray="7 9"/>
                    <path d="M97 105c37 19 36 60 81 64 57 5 41 65 96 65s75-57 118-29" stroke="#9cab9c" stroke-width="2" stroke-dasharray="5 9"/>
                    <circle cx="45" cy="320" r="8" fill="#fffefa" stroke="#32634F" stroke-width="4"/><circle cx="97" cy="105" r="7" fill="#fffefa" stroke="#32634F" stroke-width="4"/>
                    <circle cx="494" cy="150" r="9" fill="#fffefa" stroke="#BD6841" stroke-width="4"/><circle cx="402" cy="265" r="7" fill="#fffefa" stroke="#32634F" stroke-width="4"/>
                </svg>
                <div class="map-pin pin-one"><span>Jakarta</span></div>
                <div class="map-pin pin-two"><span>Surabaya</span></div>
                <div class="map-pin pin-three"><span>Bandung</span></div>
                <div class="delivery-card">
                    <div class="delivery-heading"><span class="card-icon">↗</span><span>Pratinjau dashboard</span></div>
                    <div class="delivery-number">Status <small>pengiriman</small></div>
                    <div class="delivery-progress"><span></span></div>
                    <div class="delivery-foot"><span>Ringkasan perjalanan</span><strong>Contoh</strong></div>
                </div>
                <div class="vehicle-card">
                    <div class="vehicle-icon" aria-hidden="true">▰</div>
                    <div><strong>Data terpusat</strong><span>Pesanan hingga tujuan</span></div>
                </div>
                <div class="floating-check" aria-hidden="true">✓</div>
            </div>
        </section>

        <section class="trust-strip" aria-label="Keunggulan platform">
            <div class="container trust-inner">
                <p class="trust-intro">Satu alur kerja untuk kebutuhan harian:</p>
                <div class="trust-stat"><strong>Pengiriman</strong><span>Pesanan dan status perjalanan</span></div>
                <div class="trust-stat"><strong>Armada</strong><span>Kendaraan dan penugasan</span></div>
                <div class="trust-stat"><strong>Operasional</strong><span>Informasi yang mudah ditinjau</span></div>
            </div>
        </section>

        <section class="features section container" id="fitur">
            <div class="section-heading">
                <span class="eyebrow">Semua proses, satu tempat</span>
                <h2>Jaga setiap proses<br><span>tetap terlihat.</span></h2>
                <p>Informasi operasional disusun agar tim tahu apa yang perlu dikerjakan berikutnya.</p>
            </div>
            <div class="feature-grid">
                <article class="feature-card">
                    <span class="feature-icon icon-blue" aria-hidden="true">01</span>
                    <h3>Lacak setiap perjalanan</h3>
                    <p>Lihat posisi dan status pengiriman secara langsung. Tak perlu lagi menebak paket sedang di mana.</p>
                    <a href="<?= esc(site_url('login')) ?>">Lihat dashboard <span aria-hidden="true">→</span></a>
                </article>
                <article class="feature-card">
                    <span class="feature-icon icon-orange" aria-hidden="true">02</span>
                    <h3>Kelola armada dengan mudah</h3>
                    <p>Atur kendaraan, pengemudi, dan rute agar setiap perjalanan berjalan lebih efisien.</p>
                    <a href="<?= esc(site_url('login')) ?>">Kenali fiturnya <span aria-hidden="true">→</span></a>
                </article>
                <article class="feature-card">
                    <span class="feature-icon icon-green" aria-hidden="true">03</span>
                    <h3>Tinjau pekerjaan harian</h3>
                    <p>Lihat ringkasan operasional untuk membantu tim menentukan prioritas kerja.</p>
                    <a href="<?= esc(site_url('login')) ?>">Lihat ringkasan <span aria-hidden="true">→</span></a>
                </article>
            </div>
        </section>

        <section class="workflow-section" id="cara-kerja">
            <div class="container workflow">
                <div class="workflow-copy">
                    <span class="eyebrow">Alur kerja yang jelas</span>
                    <h2>Dari pesanan<br><span>sampai tujuan.</span></h2>
                    <p>Catat informasi, atur penugasan, lalu tinjau perkembangan pengiriman dari tempat yang sama.</p>
                    <a class="button button-primary" href="<?= esc(site_url('login')) ?>">Masuk ke sistem <span aria-hidden="true">→</span></a>
                </div>
                <div class="steps">
                    <article class="step"><span class="step-number">01</span><div><h3>Catat pengiriman</h3><p>Masukkan detail pesanan agar tim memiliki informasi yang sama.</p></div></article>
                    <article class="step"><span class="step-number">02</span><div><h3>Atur armada dan rute</h3><p>Pasangkan pengiriman dengan kendaraan dan pengemudi yang tersedia.</p></div></article>
                    <article class="step"><span class="step-number">03</span><div><h3>Pantau hingga tujuan</h3><p>Ikuti progres perjalanan dan ketahui saat paket tiba.</p></div></article>
                </div>
            </div>
        </section>

        <section class="cta-section container" id="tentang">
            <div class="cta-panel">
                <div><span class="eyebrow">Lintas · Operasional logistik</span><h2>Mulai dengan gambaran kerja<br>yang lebih jelas.</h2></div>
                <a class="button button-light" href="<?= esc(site_url('login')) ?>">Buka halaman masuk <span aria-hidden="true">→</span></a>
                <div class="cta-decoration" aria-hidden="true"></div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <a class="brand footer-brand" href="<?= esc(site_url('/')) ?>"><span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><path d="M4 10.5 16 4l12 6.5v11L16 28 4 21.5v-11Z" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/><path d="m10 13.5 6 3.2 6-3.2M16 17v7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span><span>lintas<span class="brand-dot">.</span></span></a>
            <p>Menjaga setiap pengiriman tetap bergerak.</p>
            <span class="copyright">© <?= date('Y') ?> Lintas. Semua hak dilindungi.</span>
        </div>
    </footer>
    <script src="<?= esc(base_url('assets/js/site.js')) ?>" defer></script>
</body>
</html>
