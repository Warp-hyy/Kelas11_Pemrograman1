<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Academy — Platform Belajar Bahasa Pemrograman</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --bg: #f8f9fa;
            --surface: #ffffff;
            --accent: #0d7377;
            --text-primary: #1a1a1a;
            --text-secondary: #64748b;
            --border: #e2e8f0;
        }
        body { font-family: 'Inter', system-ui, sans-serif; background: var(--bg); color: var(--text-primary); line-height: 1.6; }
        nav { display: flex; justify-content: space-between; align-items: center; padding: 1.5rem 2rem; max-width: 1200px; margin: 0 auto; }
        .logo { font-weight: 700; font-size: 1.5rem; color: var(--accent); }
        .btn { padding: 0.75rem 1.5rem; border-radius: 8px; font-weight: 600; text-decoration: none; cursor: pointer; transition: all 0.2s; }
        .btn-primary { background: var(--accent); color: white; }
        .btn-secondary { background: transparent; color: var(--accent); border: 1px solid var(--accent); }
        .hero { max-width: 1200px; margin: 0 auto; padding: 4rem 2rem; text-align: center; }
        .hero h1 { font-size: 3rem; margin-bottom: 1.5rem; }
        .hero p { color: var(--text-secondary); max-width: 600px; margin: 0 auto 2rem; }
        .features { max-width: 1200px; margin: 0 auto; padding: 2rem; }
        .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; }
        .feature-card { background: var(--surface); border: 1px solid var(--border); padding: 2rem; border-radius: 12px; }
        footer { text-align: center; padding: 3rem; color: var(--text-secondary); }
    </style>
</head>
<body>
    <nav>
        <div class="logo">academy</div>
        <a href="/login" class="btn btn-secondary">Login</a>
    </nav>
    <section class="hero">
        <h1>Platform Belajar Bahasa Pemrograman</h1>
        <p>Jelajahi jalur belajar terstruktur untuk berbagai bahasa pemrograman. Dari pemula hingga mahir, terorganisir dengan rapi.</p>
        <div style="display: flex; gap: 1rem; justify-content: center;">
            <a href="/login" class="btn btn-primary">Mulai Belajar</a>
        </div>
    </section>
    <section class="features">
        <div class="features-grid">
            <div class="feature-card"><h3>Materi Terstruktur</h3><p>Jalur belajar dari dasar hingga advanced.</p></div>
            <div class="feature-card"><h3>Pantau Kemajuan</h3><p>Lihat progress belajar secara real-time.</p></div>
            <div class="feature-card"><h3>Komunitas</h3><p>Bergabung dengan ribuan pelajar lain.</p></div>
        </div>
    </section>
    <footer>&copy; 2024 Academy.</footer>
</body>
</html>