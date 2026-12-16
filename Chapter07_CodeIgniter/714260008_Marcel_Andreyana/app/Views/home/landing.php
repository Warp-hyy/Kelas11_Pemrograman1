<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Temukan cara baru untuk beristirahat dan menjelajahi kota bersama Bobobox.">
    <title>Bobobox — Rehat dengan cara baru</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/landing.css') ?>">
</head>
<body>
    <?php $currentUser = session()->get('auth_user'); ?>
    <header class="site-header">
        <a class="wordmark" href="<?= site_url('/') ?>" aria-label="Bobobox, beranda">
            <span class="wordmark-icon" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
            <span>bobobox</span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav" aria-label="Buka menu">
            <span></span><span></span>
        </button>
        <nav class="main-nav" id="main-nav">
            <a href="#pengalaman">Pengalaman</a>
            <a href="#keunggulan">Kenapa Bobobox</a>
            <a href="#cara-pesan">Cara pesan</a>
            <?php if ($currentUser === null): ?>
                <a href="<?= site_url('register') ?>">Daftar</a>
                <a class="nav-cta" href="<?= site_url('login') ?>">Masuk <span aria-hidden="true">↗</span></a>
            <?php else: ?>
                <a href="<?= site_url('akun') ?>">Hai, <?= esc($currentUser['name']) ?></a>
                <?php if ($currentUser['role'] === 'admin'): ?>
                    <a href="<?= site_url('pengguna') ?>">Panel admin</a>
                <?php endif ?>
                <form class="nav-logout-form" method="post" action="<?= site_url('logout') ?>">
                    <?= csrf_field() ?>
                    <button class="nav-logout" type="submit">Keluar</button>
                </form>
            <?php endif ?>
        </nav>
    </header>

    <main>
        <?php if ($success = session()->getFlashdata('success')): ?>
            <p class="landing-notice" role="status"><?= esc($success) ?></p>
        <?php endif ?>
        <section class="hero">
            <div class="hero-copy">
                <p class="eyebrow"><span class="eyebrow-dot"></span> ISTIRAHAT, DENGAN CARA BARU</p>
                <h1>Temukan ruang<br>untuk <em>berhenti</em><br>sejenak.</h1>
                <p class="hero-description">Di tengah perjalanan dan ramainya kota, selalu ada ruang kecil untuk mengisi ulang energi. Selamat datang di pengalaman menginap Bobobox.</p>
                <a class="button button-dark" href="#pengalaman">Kenali pengalaman kami <span aria-hidden="true">↓</span></a>
                <div class="hero-proof">
                    <span class="proof-icon" aria-hidden="true">✦</span>
                    <span>Ruang nyaman untuk cerita perjalananmu</span>
                </div>
            </div>

            <div class="hero-art" role="img" aria-label="Ilustrasi pod Bobobox yang nyaman di bawah langit malam">
                <div class="art-sun"></div>
                <span class="star star-one">✳</span>
                <span class="star star-two">✦</span>
                <span class="star star-three">·</span>
                <span class="star star-four">✧</span>
                <div class="art-label"><span class="label-pulse"></span> YOUR LITTLE SPACE</div>
                <div class="pod-scene">
                    <div class="pod pod-back">
                        <div class="pod-window"></div>
                        <div class="pod-door"></div>
                    </div>
                    <div class="pod pod-front">
                        <div class="pod-window"><span></span></div>
                        <div class="pod-door"><span></span></div>
                        <div class="pod-light"></div>
                    </div>
                    <div class="pod-shadow"></div>
                </div>
                <div class="art-caption">
                    <span class="caption-mark">b.</span>
                    <span><strong>Ruang kecil, rasa yang besar.</strong><small>Tempatmu memulai cerita baru.</small></span>
                </div>
                <span class="art-index">01 — 03</span>
            </div>
            <div class="hero-side-note">SLEEP WELL. GO FAR.</div>
        </section>

        <section class="intro section-wrap" id="pengalaman">
            <div class="section-kicker">LEBIH DARI SEKADAR TEMPAT TIDUR</div>
            <div class="intro-grid">
                <h2>Beristirahat<br>jadi bagian dari<br><em>petualangan.</em></h2>
                <div class="intro-copy">
                    <p>Perjalanan yang menyenangkan dimulai dari istirahat yang berkualitas. Bobobox menghadirkan cara menginap yang praktis, personal, dan dekat dengan hal-hal seru di sekitarmu.</p>
                    <a class="text-link" href="#keunggulan">Temukan yang membuatnya berbeda <span aria-hidden="true">↗</span></a>
                </div>
            </div>
        </section>

        <section class="benefits" id="keunggulan">
            <div class="section-wrap">
                <div class="benefits-heading">
                    <div>
                        <div class="section-kicker">DIBUAT UNTUK CARA JALAN-JALANMU</div>
                        <h2>Nyaman. Praktis.<br><em>Tetap terasa personal.</em></h2>
                    </div>
                    <p>Semua yang kamu butuhkan untuk tidur nyenyak dan bangun siap menjelajah lagi.</p>
                </div>
                <div class="benefit-grid">
                    <article class="benefit-card">
                        <span class="card-number">01</span>
                        <span class="benefit-icon icon-space" aria-hidden="true"><i></i><i></i></span>
                        <h3>Ruang untuk dirimu</h3>
                        <p>Pod personal yang dirancang untuk memberimu privasi dan jeda yang nyaman.</p>
                        <span class="card-arrow" aria-hidden="true">↗</span>
                    </article>
                    <article class="benefit-card">
                        <span class="card-number">02</span>
                        <span class="benefit-icon icon-spark" aria-hidden="true">✳</span>
                        <h3>Teknologi yang mudah</h3>
                        <p>Atur suasana istirahatmu dengan pengalaman digital yang praktis.</p>
                        <span class="card-arrow" aria-hidden="true">↗</span>
                    </article>
                    <article class="benefit-card">
                        <span class="card-number">03</span>
                        <span class="benefit-icon icon-pin" aria-hidden="true"><i></i></span>
                        <h3>Lebih dekat ke kota</h3>
                        <p>Lokasi yang memudahkanmu menemukan sisi baru dari tempat yang dikunjungi.</p>
                        <span class="card-arrow" aria-hidden="true">↗</span>
                    </article>
                </div>
            </div>
        </section>

        <section class="journey section-wrap" id="cara-pesan">
            <div class="journey-visual">
                <div class="journey-orbit orbit-one"></div>
                <div class="journey-orbit orbit-two"></div>
                <div class="journey-sun"></div>
                <div class="journey-note"><span>✦</span> TAKE A BREAK, THEN GO AGAIN</div>
                <div class="journey-bottom"><span>BOBOBOX</span><span>GOOD REST, GOOD DAYS</span></div>
            </div>
            <div class="journey-copy">
                <div class="section-kicker">LANGKAH KECIL MENUJU JEDA</div>
                <h2>Perjalananmu,<br>versi yang lebih <em>ringan.</em></h2>
                <p>Pilih tujuan, temukan ruang istirahat yang pas, lalu biarkan kota berikutnya menunggumu.</p>
                <ol class="steps">
                    <li><span>01</span><div><strong>Tentukan tujuan</strong><small>Pilih kota dan tanggal perjalananmu.</small></div></li>
                    <li><span>02</span><div><strong>Pilih ruang istirahat</strong><small>Temukan pengalaman Bobobox yang cocok.</small></div></li>
                    <li><span>03</span><div><strong>Jelajahi lebih jauh</strong><small>Istirahat dengan nyaman, lanjutkan petualangan.</small></div></li>
                </ol>
                <a class="button button-dark" href="#jelajahi">Mulai jelajahi <span aria-hidden="true">↗</span></a>
            </div>
        </section>

        <section class="closing" id="jelajahi">
            <div class="closing-orb"></div>
            <div class="section-kicker">JEDA KECIL BISA BERARTI BESAR</div>
            <h2>Ke mana pun langkahmu,<br>ada ruang untuk <em>beristirahat.</em></h2>
            <p>Temukan pengalaman menginap yang membuat perjalanan terasa lebih menyenangkan.</p>
            <a class="button button-light" href="#pengalaman">Jelajahi pengalaman Bobobox <span aria-hidden="true">↗</span></a>
            <span class="closing-star star-a">✳</span>
            <span class="closing-star star-b">✦</span>
            <span class="closing-star star-c">✧</span>
        </section>
    </main>

    <footer class="site-footer">
        <a class="wordmark footer-brand" href="<?= site_url('/') ?>">
            <span class="wordmark-icon" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
            <span>bobobox</span>
        </a>
        <p>Temukan ruang untuk berhenti sejenak.</p>
        <span class="copyright">© <?= date('Y') ?> Bobobox</span>
    </footer>

    <script>
        const menuToggle = document.querySelector('.menu-toggle');
        const mainNav = document.querySelector('.main-nav');

        menuToggle.addEventListener('click', () => {
            const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
            menuToggle.setAttribute('aria-expanded', String(!isOpen));
            mainNav.classList.toggle('is-open', !isOpen);
        });

        mainNav.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                menuToggle.setAttribute('aria-expanded', 'false');
                mainNav.classList.remove('is-open');
            });
        });
    </script>
</body>
</html>
