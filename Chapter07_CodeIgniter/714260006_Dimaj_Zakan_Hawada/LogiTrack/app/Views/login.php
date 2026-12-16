<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - LogiTrack</title>
    <style>
        :root {
            --navy:#0f172a;
            --primary:#2563eb;
            --primary-dark:#1d4ed8;
            --muted:#64748b;
            --line:#e2e8f0;
        }
        * { box-sizing:border-box; }
        body { margin:0; color:var(--navy); font-family:Arial,sans-serif; background:#f1f5f9; }
        .page { min-height:100vh; display:grid; grid-template-columns:1fr 1fr; }
        .showcase { display:flex; flex-direction:column; justify-content:space-between; padding:48px; background:var(--navy); color:#fff; }
        .brand { display:flex; align-items:center; gap:12px; color:#fff; text-decoration:none; font-size:22px; font-weight:800; }
        .brand-mark { display:grid; place-items:center; width:40px; height:40px; border-radius:10px; background:var(--primary); }
        .showcase-copy { max-width:570px; }
        .showcase-copy h1 { margin:0 0 18px; font-size:42px; line-height:1.15; }
        .showcase-copy p { margin:0; color:#cbd5e1; font-size:18px; line-height:1.7; }
        .showcase-foot { color:#94a3b8; font-size:14px; }
        .login-panel { display:grid; place-items:center; padding:32px; }
        .login-card { width:min(100%,440px); padding:34px; border:1px solid var(--line); border-radius:16px; background:#fff; box-shadow:0 12px 36px rgba(15,23,42,.08); }
        .login-card h2 { margin:0 0 8px; font-size:28px; }
        .login-card > p { margin:0 0 28px; color:var(--muted); line-height:1.6; }
        label { display:block; margin-bottom:8px; font-weight:700; font-size:14px; }
        input { width:100%; margin-bottom:18px; padding:12px 13px; border:1px solid #cbd5e1; border-radius:9px; font:inherit; }
        input:focus { outline:3px solid #bfdbfe; border-color:var(--primary); }
        .btn { display:inline-flex; align-items:center; justify-content:center; width:100%; padding:12px 16px; border:0; border-radius:9px; background:var(--primary); color:#fff; text-decoration:none; font-weight:700; cursor:pointer; }
        .btn:hover { background:var(--primary-dark); }
        .back-link { display:block; margin-top:20px; color:var(--primary); text-decoration:none; text-align:center; font-weight:700; }
        @media (max-width:820px) {
            .page { grid-template-columns:1fr; }
            .showcase { min-height:auto; padding:28px 24px; }
            .showcase-copy { margin:56px 0; }
            .showcase-copy h1 { font-size:34px; }
            .showcase-foot { display:none; }
            .login-panel { padding:24px; }
        }
    </style>
</head>
<body>
<main class="page">
    <section class="showcase">
        <a class="brand" href="<?= site_url('/') ?>"><span class="brand-mark">L</span>LogiTrack</a>
        <div class="showcase-copy">
            <h1>Masuk untuk mengelola barang.</h1>
            <p>Gunakan akun Anda untuk membuka dashboard dan mengakses data inventaris LogiTrack.</p>
        </div>
        <div class="showcase-foot">Manajemen data barang yang sederhana dan teratur.</div>
    </section>
    <section class="login-panel">
        <div class="login-card">
            <h2>Masuk</h2>
            <p>Masukkan detail akun untuk melanjutkan ke dashboard.</p>
            <form method="post" action="<?= site_url('dashboard') ?>">
                <?= csrf_field() ?>
                <label for="email">Email</label>
                <input id="email" name="email" type="email" placeholder="nama@perusahaan.com" required>
                <label for="password">Password</label>
                <input id="password" name="password" type="password" placeholder="Masukkan password" required>
                <button class="btn" type="submit">Masuk ke Dashboard</button>
            </form>
            <a class="back-link" href="<?= site_url('/') ?>">Kembali ke Landing Page</a>
        </div>
    </section>
</main>
</body>
</html>
