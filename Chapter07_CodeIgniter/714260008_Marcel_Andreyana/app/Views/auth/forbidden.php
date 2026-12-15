<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akses ditolak — Bobobox</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/auth.css') ?>">
</head>
<body>
    <main class="forbidden">
        <p class="auth-eyebrow">403 · AKSES TERBATAS</p>
        <h1>Halaman ini khusus admin.</h1>
        <p>Akunmu tidak memiliki izin untuk mengelola data pengguna.</p>
        <a class="auth-button" href="<?= site_url('akun') ?>">Kembali ke akun</a>
    </main>
</body>
</html>
