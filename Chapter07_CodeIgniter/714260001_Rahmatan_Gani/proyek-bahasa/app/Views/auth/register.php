<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar — Academy</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .container { width: 100%; max-width: 420px; }
        .logo { font-family: 'JetBrains Mono', monospace; font-weight: 600; font-size: 1.5rem; margin-bottom: 2rem; text-align: center; }
        .logo span { color: var(--accent); }
        .card { background: var(--bg-card); border: 1px solid var(--border); border-radius: 12px; padding: 2rem; }
        .card h1 { font-size: 1.8rem; margin-bottom: 0.5rem; }
        .card p { color: var(--text-secondary); margin-bottom: 2rem; font-size: 0.95rem; }
        .form-group { margin-bottom: 1.5rem; }
        label { display: block; margin-bottom: 0.5rem; font-weight: 500; }
        input {
            width: 100%;
            padding: 0.85rem 1rem;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text-primary);
            font-family: 'Inter', system-ui, sans-serif;
            font-size: 1rem;
            transition: all 0.2s;
        }
        input:focus { outline: none; border-color: var(--accent); background: rgba(0, 255, 204, 0.08); }
        input::placeholder { color: var(--text-secondary); }
        .btn {
            width: 100%;
            padding: 1rem;
            background: var(--accent);
            color: var(--bg-dark);
            border: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.2s;
            font-family: 'Inter', system-ui, sans-serif;
        }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0, 255, 204, 0.3); }
        .link-group { margin-top: 1.5rem; text-align: center; }
        .link-group a { color: var(--accent); text-decoration: none; font-weight: 500; }
        .login-link { margin-top: 1rem; font-size: 0.9rem; color: var(--text-secondary); }
        .login-link a { color: var(--accent); text-decoration: none; }
        .alert { padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.95rem; }
        .alert-error { background: rgba(255, 107, 107, 0.15); border: 1px solid rgba(255, 107, 107, 0.3); color: #ff9999; }
        .alert-success { background: rgba(81, 207, 102, 0.15); border: 1px solid rgba(81, 207, 102, 0.3); color: #81c76d; }
        @media (max-width: 480px) { .card { padding: 1.5rem; } .card h1 { font-size: 1.5rem; } }
        :focus-visible { outline: 2px solid var(--accent); outline-offset: 2px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">aca<span>demy</span></div>
        <div class="card">
            <h1>Daftar</h1>
            <p>Bergabunglah dengan ribuan pelajar lainnya</p>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-error"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <form action="/auth/doRegister" method="POST">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="full_name">Nama Lengkap</label>
                    <input type="text" id="full_name" name="full_name" placeholder="Masukkan nama lengkap Anda" required value="<?= old('full_name') ?>">
                </div>
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Pilih username unik" required value="<?= old('username') ?>">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Alamat email Anda" required value="<?= old('email') ?>">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Minimal 6 karakter" required>
                </div>
                <button type="submit" class="btn">Daftar Sekarang</button>
            </form>
            <div class="link-group"><a href="/">← Kembali ke beranda</a></div>
            <div class="login-link">Sudah punya akun? <a href="/login">Masuk di sini</a></div>
        </div>
    </div>
</body>
</html>
