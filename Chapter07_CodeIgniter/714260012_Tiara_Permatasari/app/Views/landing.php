<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Bobobox - ruang nyaman untuk istirahat dan produktivitas.">
    <title>Bobobox | Smart Stay, Better Life</title>
    <style>
        :root {
            --ink: #16233b;
            --orange: #f47b35;
            --orange-dark: #df6222;
            --cream: #fffaf5;
            --blue: #eef4f8;
            --muted: #697386;
            --line: #e7eaf0;
        }
        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background: #fff;
        }
        a { color: inherit; text-decoration: none; }
        .container { width: min(1180px, calc(100% - 40px)); margin: 0 auto; }
        .nav {
            height: 82px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .brand { display: flex; align-items: center; gap: 10px; font-size: 24px; font-weight: 900; letter-spacing: -1px; }
        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--orange);
            position: relative;
            transform: rotate(-4deg);
        }
        .brand-mark::after {
            content: "";
            position: absolute;
            width: 15px;
            height: 15px;
            border: 4px solid #fff;
            border-radius: 50%;
            left: 7px;
            top: 7px;
        }
        .nav-links { display: flex; align-items: center; gap: 32px; font-size: 14px; font-weight: 700; }
        .nav-links a:hover { color: var(--orange); }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 46px;
            padding: 0 20px;
            border-radius: 10px;
            border: 1px solid transparent;
            font-weight: 800;
            transition: .2s ease;
        }
        .btn-primary { background: var(--orange); color: #fff; box-shadow: 0 12px 30px rgba(244,123,53,.22); }
        .btn-primary:hover { background: var(--orange-dark); transform: translateY(-2px); }
        .btn-outline { border-color: var(--line); background: #fff; }
        .btn-outline:hover { border-color: var(--orange); color: var(--orange); }
        .hero {
            min-height: 620px;
            background:
                radial-gradient(circle at 78% 30%, rgba(244,123,53,.10), transparent 20%),
                linear-gradient(135deg, #fff 0%, var(--cream) 100%);
            border-top: 1px solid #f3eee8;
            overflow: hidden;
        }
        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1.08fr;
            gap: 48px;
            align-items: center;
            min-height: 620px;
        }
        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--orange);
            font-size: 13px;
            font-weight: 900;
            letter-spacing: .12em;
            text-transform: uppercase;
        }
        .eyebrow::before { content: ""; width: 28px; height: 3px; background: var(--orange); border-radius: 99px; }
        h1 { margin: 18px 0 20px; max-width: 620px; font-size: clamp(48px, 6vw, 78px); line-height: .98; letter-spacing: -4px; }
        h1 span { color: var(--orange); }
        .hero-copy { max-width: 520px; color: var(--muted); font-size: 18px; line-height: 1.75; }
        .hero-actions { display: flex; gap: 12px; margin-top: 34px; }
        .hero-visual { position: relative; height: 520px; }
        .room-card {
            position: absolute;
            right: 8px;
            top: 30px;
            width: 88%;
            height: 440px;
            border-radius: 32px 32px 120px 32px;
            background:
                linear-gradient(145deg, rgba(22,35,59,.04), rgba(22,35,59,.4)),
                linear-gradient(145deg, #d7c2a7 0 43%, #9ba5a5 43% 56%, #dbe1df 56%);
            box-shadow: 0 32px 70px rgba(22,35,59,.16);
            overflow: hidden;
        }
        .room-card::before {
            content: "";
            position: absolute;
            width: 72%;
            height: 44%;
            left: 14%;
            bottom: 12%;
            border-radius: 8px 8px 22px 22px;
            background:
                linear-gradient(90deg, #ece5da 0 49%, #9d6d48 49% 52%, #ece5da 52%);
            box-shadow: 0 20px 30px rgba(39,44,53,.22);
        }
        .room-card::after {
            content: "";
            position: absolute;
            width: 150px;
            height: 150px;
            right: -35px;
            bottom: -35px;
            border: 28px solid rgba(255,255,255,.58);
            border-radius: 50%;
        }
        .floating-card {
            position: absolute;
            z-index: 2;
            left: 0;
            bottom: 30px;
            width: 210px;
            padding: 18px;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 18px 45px rgba(22,35,59,.16);
        }
        .floating-card strong { display: block; font-size: 28px; margin-bottom: 4px; }
        .floating-card span { color: var(--muted); font-size: 13px; }
        .section { padding: 92px 0; }
        .section-heading { display: flex; justify-content: space-between; align-items: end; margin-bottom: 36px; }
        .section-heading h2 { max-width: 590px; margin: 12px 0 0; font-size: clamp(36px, 4vw, 52px); line-height: 1.05; letter-spacing: -2px; }
        .features { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
        .feature {
            min-height: 220px;
            padding: 28px;
            border: 1px solid var(--line);
            border-radius: 18px;
            background: #fff;
        }
        .feature:nth-child(2) { background: var(--ink); color: #fff; border-color: var(--ink); }
        .feature-icon {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: #fff3ec;
            color: var(--orange);
            font-size: 20px;
            font-weight: 900;
            margin-bottom: 34px;
        }
        .feature:nth-child(2) .feature-icon { background: rgba(255,255,255,.1); color: #fff; }
        .feature h3 { margin: 0 0 10px; font-size: 20px; }
        .feature p { margin: 0; color: var(--muted); line-height: 1.7; }
        .feature:nth-child(2) p { color: #cbd5e1; }
        .cta {
            margin-bottom: 40px;
            border-radius: 24px;
            background: var(--blue);
            padding: 50px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .cta h2 { margin: 8px 0 0; font-size: 42px; letter-spacing: -2px; }
        footer { border-top: 1px solid var(--line); padding: 28px 0; color: var(--muted); font-size: 14px; }
        .footer-row { display: flex; justify-content: space-between; align-items: center; }
        .menu-button { display: none; border: 0; background: none; font-size: 24px; color: var(--ink); }
        @media (max-width: 860px) {
            .nav-links {
                display: none;
                position: absolute;
                z-index: 3;
                top: 72px;
                right: 20px;
                left: 20px;
                padding: 18px;
                align-items: stretch;
                flex-direction: column;
                gap: 18px;
                border: 1px solid var(--line);
                border-radius: 14px;
                background: #fff;
                box-shadow: 0 16px 36px rgba(22,35,59,.12);
            }
            .nav-links.is-open { display: flex; }
            .menu-button { display: block; }
            .hero-grid { grid-template-columns: 1fr; padding: 50px 0 20px; }
            .hero { min-height: auto; }
            .hero-visual { height: 400px; }
            .room-card { width: 92%; height: 350px; }
            .features { grid-template-columns: 1fr; }
            .section-heading { align-items: start; flex-direction: column; gap: 18px; }
            .cta { padding: 32px; align-items: start; flex-direction: column; gap: 24px; }
        }
        @media (max-width: 540px) {
            .container { width: min(100% - 28px, 1180px); }
            h1 { font-size: 48px; letter-spacing: -2.5px; }
            .hero-actions { flex-direction: column; }
            .hero-actions .btn { width: 100%; }
            .hero-visual { height: 340px; }
            .room-card { width: 100%; height: 300px; }
            .floating-card { width: 180px; }
            .section { padding: 64px 0; }
            .cta h2 { font-size: 34px; }
            .footer-row { gap: 12px; align-items: start; flex-direction: column; }
        }
    </style>
</head>
<body>
    <header>
        <nav class="container nav" aria-label="Navigasi utama">
            <a class="brand" href="<?= site_url('/') ?>" aria-label="Bobobox beranda">
                <span class="brand-mark"></span>
                <span>bobobox</span>
            </a>
            <div class="nav-links" id="nav-links">
                <a href="#stay">Our Stays</a>
                <a href="#about">About Us</a>
                <a href="#experience">Experience</a>
                <a class="btn btn-outline" href="<?= site_url('dashboard') ?>">Masuk Dashboard</a>
            </div>
            <button class="menu-button" type="button" aria-label="Buka menu" aria-controls="nav-links" aria-expanded="false">☰</button>
        </nav>
    </header>

    <main>
        <section class="hero" id="stay">
            <div class="container hero-grid">
                <div>
                    <div class="eyebrow">Smart stay for everyone</div>
                    <h1>Rest easy.<br><span>Live better.</span></h1>
                    <p class="hero-copy">Nikmati pengalaman menginap yang nyaman, privat, dan efisien. Bobobox hadir untuk perjalanan kerja, liburan, maupun istirahat singkatmu.</p>
                    <div class="hero-actions">
                        <a class="btn btn-primary" href="#about">Explore Bobobox</a>
                        <a class="btn btn-outline" href="<?= site_url('login') ?>">Masuk</a>
                    </div>
                </div>
                <div class="hero-visual" aria-label="Ilustrasi kamar Bobobox">
                    <div class="room-card"></div>
                    <div class="floating-card">
                        <strong>4.9 ★</strong>
                        <span>Pengalaman tamu teratas</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="section" id="experience">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <div class="eyebrow">Why Bobobox</div>
                        <h2>Everything you need to feel at home.</h2>
                    </div>
                </div>
                <div class="features">
                    <article class="feature">
                        <div class="feature-icon">01</div>
                        <h3>Smart & Private</h3>
                        <p>Ruang pribadi yang dirancang tenang dengan teknologi akses modern.</p>
                    </article>
                    <article class="feature">
                        <div class="feature-icon">02</div>
                        <h3>Always Comfortable</h3>
                        <p>Kasur berkualitas, ventilasi baik, pencahayaan, dan kenyamanan dalam satu ruang.</p>
                    </article>
                    <article class="feature">
                        <div class="feature-icon">03</div>
                        <h3>Effortless Booking</h3>
                        <p>Proses pemesanan cepat dan praktis, kapan pun dan dari mana pun kamu berada.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="container" id="about">
            <div class="cta">
                <div>
                    <div class="eyebrow">Stay your way</div>
                    <h2>Siap untuk istirahat lebih baik?</h2>
                </div>
                <a class="btn btn-primary" href="<?= site_url('pengguna') ?>">Kelola Pengguna</a>
            </div>
        </section>
    </main>

    <footer>
        <div class="container footer-row">
            <a class="brand" href="<?= site_url('/') ?>"><span class="brand-mark"></span><span>bobobox</span></a>
            <span>© <?= date('Y') ?> Bobobox. Smart stay for better life.</span>
        </div>
    </footer>
<script>
    const menuButton = document.querySelector('.menu-button');
    const navLinks = document.querySelector('#nav-links');

    menuButton.addEventListener('click', () => {
        const isOpen = navLinks.classList.toggle('is-open');
        menuButton.setAttribute('aria-expanded', String(isOpen));
        menuButton.setAttribute('aria-label', isOpen ? 'Tutup menu' : 'Buka menu');
    });
</script>
</body>
</html>
