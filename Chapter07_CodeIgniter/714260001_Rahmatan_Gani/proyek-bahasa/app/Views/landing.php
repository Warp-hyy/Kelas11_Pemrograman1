<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Academy — Platform Belajar Bahasa Pemrograman</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --bg-dark: #0a0e27;
            --bg-card: #1a1f3a;
            --accent: #00ffcc;
            --text-primary: #e6e9f0;
            --text-secondary: #a0a9b8;
            --border: #2a3550;
        }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: linear-gradient(135deg, var(--bg-dark) 0%, #0f1535 100%);
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
        }
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
            border-bottom: 1px solid var(--border);
        }
        .logo { font-family: 'JetBrains Mono', monospace; font-weight: 600; font-size: 1.5rem; }
        .logo span { color: var(--accent); }
        nav ul { display: flex; gap: 2rem; list-style: none; }
        nav a { color: var(--text-secondary); text-decoration: none; font-weight: 500; transition: color 0.2s; border-bottom: 2px solid transparent; padding-bottom: 0.25rem; }
        nav a:hover { color: var(--accent); border-bottom-color: var(--accent); }
        .hero {
            max-width: 1200px;
            margin: 0 auto;
            padding: 6rem 2rem 4rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }
        .hero h1 { font-size: clamp(2.5rem, 5vw, 4rem); font-weight: 700; line-height: 1.1; margin-bottom: 1.5rem; letter-spacing: -0.02em; }
        .hero h1 .accent { color: var(--accent); }
        .hero p { color: var(--text-secondary); font-size: 1.1rem; margin-bottom: 2rem; max-width: 50ch; line-height: 1.8; }
        .cta-group { display: flex; gap: 1rem; margin-bottom: 3rem; }
        .btn {
            padding: 0.9rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid transparent;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.2s;
            font-family: 'Inter', system-ui, sans-serif;
        }
        .btn-primary { background: var(--accent); color: var(--bg-dark); }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0, 255, 204, 0.3); }
        .btn-secondary { background: transparent; color: var(--accent); border: 1px solid var(--accent); }
        .btn-secondary:hover { background: rgba(0, 255, 204, 0.1); }
        .hero-visual { display: flex; flex-direction: column; gap: 1rem; }
        .card-preview {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.5rem;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.9rem;
        }
        .card-preview .label { color: var(--accent); margin-bottom: 0.5rem; }
        .card-preview .content { color: var(--text-secondary); }
        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-top: 2rem; }
        .stat { display: flex; flex-direction: column; }
        .stat-value { font-size: 2rem; font-weight: 700; color: var(--accent); }
        .stat-label { color: var(--text-secondary); font-size: 0.9rem; }
        .features { max-width: 1200px; margin: 0 auto; padding: 5rem 2rem; }
        .features h2 { font-size: 2.5rem; margin-bottom: 3rem; text-align: center; }
        .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; }
        .feature-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 2rem;
            transition: all 0.3s;
        }
        .feature-card:hover { border-color: var(--accent); transform: translateY(-4px); }
        .feature-icon {
            width: 3rem;
            height: 3rem;
            background: rgba(0, 255, 204, 0.1);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }
        .feature-card h3 { font-size: 1.3rem; margin-bottom: 0.75rem; }
        .feature-card p { color: var(--text-secondary); line-height: 1.7; }
        footer {
            max-width: 1200px;
            margin: 0 auto;
            padding: 3rem 2rem;
            border-top: 1px solid var(--border);
            text-align: center;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }
        @media (max-width: 768px) {
            .hero { grid-template-columns: 1fr; padding: 3rem 1.5rem 2rem; gap: 2rem; }
            nav ul { gap: 1rem; }
            nav a { font-size: 0.9rem; }
            .cta-group { flex-direction: column; }
            .features-grid { grid-template-columns: 1fr; }
            .hero h1 { font-size: 2rem; }
            nav { padding: 1rem 1.5rem; }
        }
        :focus-visible { outline: 2px solid var(--accent); outline-offset: 4px; }
    </style>
</head>
<body>
    <nav>
        <div class="logo">aca<span>demy</span></div>
        <ul>
            <li><a href="#fitur">Fitur</a></li>
            <li><a href="/login" class="btn btn-secondary" style="display: inline-block; padding: 0.5rem 1.2rem; border-radius: 6px;">Login</a></li>
        </ul>
    </nav>
    <main>
        <section class="hero">
            <div>
                <h1>Platform Belajar <span class="accent">Bahasa Pemrograman</span></h1>
                <p>Jelajahi jalur belajar terstruktur untuk berbagai bahasa pemrograman. Dari pemula hingga mahir, kami siap membimbing perjalanan belajar Anda dengan materi yang terorganisir dengan baik.</p>
                <div class="cta-group">
                    <a href="/login" class="btn btn-primary">Mulai Belajar</a>
                    <a href="#fitur" class="btn btn-secondary">Pelajari Lebih Lanjut</a>
                </div>
                <div class="stats">
                    <div class="stat"><div class="stat-value">9</div><div class="stat-label">Bahasa Pemrograman</div></div>
                    <div class="stat"><div class="stat-value">50+</div><div class="stat-label">Jalur Belajar</div></div>
                    <div class="stat"><div class="stat-value">100%</div><div class="stat-label">Gratis & Terbuka</div></div>
                </div>
            </div>
            <div class="hero-visual">
                <div class="card-preview"><div class="label">» Bahasa</div><div class="content"><div>Python</div><div>Level: 5 | Urutan: 1</div></div></div>
                <div class="card-preview"><div class="label">» Bahasa</div><div class="content"><div>JavaScript</div><div>Level: 4 | Urutan: 2</div></div></div>
                <div class="card-preview"><div class="label">» Status: Terdaftar</div><div class="content">Akses penuh ke semua materi pembelajaran</div></div>
            </div>
        </section>
        <section class="features" id="fitur">
            <h2>Mengapa Academy?</h2>
            <div class="features-grid">
                <div class="feature-card"><div class="feature-icon">📚</div><h3>Materi Terstruktur</h3><p>Setiap bahasa dirancang dengan jalur pembelajaran yang jelas, dari level dasar hingga advanced.</p></div>
                <div class="feature-card"><div class="feature-icon">🎯</div><h3>Target Pembelajaran</h3><p>Ketahui dengan pasti apa yang harus dipelajari dan urutan mempelajarinya untuk hasil optimal.</p></div>
                <div class="feature-card"><div class="feature-icon">⚡</div><h3>Akses Cepat</h3><p>Daftar dan mulai belajar hanya dalam hitungan menit. Tanpa birokrasi, langsung ke materi.</p></div>
                <div class="feature-card"><div class="feature-icon">🔒</div><h3>Aman & Terpercaya</h3><p>Data Anda dilindungi dengan enkripsi standar industri. Privasi adalah prioritas kami.</p></div>
                <div class="feature-card"><div class="feature-icon">📊</div><h3>Pantau Kemajuan</h3><p>Lihat progress pembelajaran Anda secara real-time dan motivasi diri untuk terus berkembang.</p></div>
                <div class="feature-card"><div class="feature-icon">💬</div><h3>Komunitas</h3><p>Bergabung dengan ribuan pelajar lain. Berbagi pengalaman dan saling mendukung perjalanan belajar.</p></div>
            </div>
        </section>
    </main>
    <footer><p>&copy; 2024 Academy. Platform pembelajaran gratis untuk bahasa pemrograman. Dibuat dengan ❤️ untuk pelajar Indonesia.</p></footer>
</body>
</html>
