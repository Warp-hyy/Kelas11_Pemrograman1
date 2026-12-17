<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — Academy</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #f8f9fa; --surface: #ffffff; --accent: #0d7377; --border: #e2e8f0; --text: #1a1a1a; --error: #dc2626; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); display: flex; align-items: center; justify-content: center; min-height: 100vh; padding: 1rem; }
        .card { background: var(--surface); padding: 2.5rem; border-radius: 12px; border: 1px solid var(--border); width: 100%; max-width: 400px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        h1 { margin-bottom: 2rem; color: var(--text); font-size: 1.5rem; }
        .form-group { margin-bottom: 1.2rem; }
        label { display: block; margin-bottom: 0.5rem; font-weight: 500; color: var(--text); font-size: 0.95rem; }
        input { width: 100%; padding: 0.8rem; border: 1px solid var(--border); border-radius: 8px; font-family: 'Inter', sans-serif; font-size: 0.95rem; transition: border-color 0.2s; }
        input:focus { outline: none; border-color: var(--accent); }
        button { width: 100%; padding: 0.8rem; background: var(--accent); color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 0.95rem; transition: background 0.2s; }
        button:hover { background: #0a5a63; }
        .footer { text-align: center; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border); }
        .footer a { color: var(--accent); text-decoration: none; font-weight: 500; }
        .alert { padding: 1rem; border-radius: 8px; margin-bottom: 1rem; }
        .alert-error { background: #fee2e2; color: var(--error); border: 1px solid #fecaca; font-size: 0.9rem; }
        .demo { font-size: 0.85rem; color: #64748b; margin-top: 1rem; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Masuk ke akun</h1>
        
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        
        <form action="/auth/authenticate" method="POST">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="username">Username atau Email</label>
                <input type="text" id="username" name="username" required autofocus>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Masuk</button>
        </form>
        
        <div class="footer">
            <p>Belum punya akun? <a href="/register">Daftar di sini</a></p>
            <div class="demo">Demo: admin / demo123</div>
        </div>
    </div>
</body>
</html>