<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - SIAKAD Kelas 1A</title>
    <style>
        * { box-sizing: border-box; }
        body { min-height: 100vh; display: grid; place-items: center; margin: 0; padding: 20px; background: #f2f5fb; color: #172033; font-family: Arial, sans-serif; }
        .card { width: min(100%, 420px); padding: 34px; border: 1px solid #e5eaf2; border-radius: 18px; background: #fff; box-shadow: 0 18px 55px rgba(30,55,110,.12); }
        .brand { display: flex; align-items: center; gap: 10px; margin-bottom: 28px; font-size: 15px; font-weight: 800; }
        .mark { display: grid; width: 38px; height: 38px; place-items: center; border-radius: 12px; background: #315ee8; color: #fff; }
        h1 { margin: 0 0 8px; font-size: 28px; }
        .intro { margin: 0 0 24px; color: #64748b; font-size: 14px; line-height: 1.6; }
        label { display: block; margin: 16px 0 7px; font-size: 13px; font-weight: 700; }
        input { width: 100%; height: 44px; padding: 0 12px; border: 1px solid #cbd5e1; border-radius: 9px; font: inherit; }
        input:focus { border-color: #315ee8; outline: 3px solid #315ee822; }
        button { width: 100%; height: 46px; margin-top: 22px; border: 0; border-radius: 9px; background: #315ee8; color: #fff; font-size: 14px; font-weight: 800; cursor: pointer; }
        button:hover { background: #244bc4; }
        .alert { margin-bottom: 16px; padding: 12px; border-radius: 9px; font-size: 13px; line-height: 1.5; }
        .error { background: #fee2e2; color: #991b1b; }
        .notice { background: #fff7ed; color: #9a3412; }
        .back { display: block; margin-top: 20px; color: #64748b; font-size: 13px; text-align: center; text-decoration: none; }
        .back:hover { color: #315ee8; }
    </style>
</head>
<body>
    <main class="card">
        <div class="brand"><span class="mark">1A</span><span>SIAKAD Kelas 1A</span></div>
        <h1>Selamat datang</h1>
        <p class="intro">Masuk untuk mengelola data akademik kelas 1A.</p>

        <?php if ($configurationMissing): ?>
            <div class="alert notice">Login belum dikonfigurasi. Tambahkan <code>auth.username</code> dan <code>auth.passwordHash</code> di file <code>.env</code>.</div>
        <?php elseif (session('error')): ?>
            <div class="alert error"><?= esc(session('error')) ?></div>
        <?php endif ?>

        <form method="post" action="/login">
            <?= csrf_field() ?>
            <label for="username">Username</label>
            <input id="username" name="username" type="text" autocomplete="username" required>

            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>

            <button type="submit" <?= $configurationMissing ? 'disabled' : '' ?>>Masuk</button>
        </form>
        <a class="back" href="/">← Kembali ke beranda</a>
    </main>
</body>
</html>
