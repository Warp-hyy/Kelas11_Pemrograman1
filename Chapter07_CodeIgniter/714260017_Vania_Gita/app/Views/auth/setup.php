<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Buat akun pengguna pertama untuk Lintas.">
    <title>Buat akun awal — Lintas</title>
    <link rel="stylesheet" href="<?= esc(base_url('assets/css/site.css')) ?>">
</head>
<body class="login-page">
    <main class="login-main setup-main">
        <div class="login-card">
            <a class="back-link" href="<?= esc(site_url('/')) ?>"><span aria-hidden="true">←</span> Kembali ke beranda</a>
            <div class="login-heading">
                <span class="login-mobile-mark">lintas<span class="brand-dot">.</span></span>
                <h2>Buat akun awal</h2>
                <p>Akun ini hanya bisa dibuat sekali untuk menyiapkan akses pertama.</p>
            </div>

            <?php if (! empty($errors)): ?>
                <div class="form-notice" role="alert">
                    <?php foreach ($errors as $error): ?>
                        <p><?= esc($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form class="login-form" action="<?= esc(site_url('setup')) ?>" method="post">
                <?= csrf_field() ?>
                <label for="name">Nama</label>
                <div class="input-wrap">
                    <input id="name" name="name" type="text" placeholder="Nama lengkap" autocomplete="name" value="<?= esc($name ?? '') ?>" required>
                </div>

                <label for="email">Email</label>
                <div class="input-wrap">
                    <input id="email" name="email" type="email" placeholder="nama@perusahaan.com" autocomplete="username" value="<?= esc($email ?? '') ?>" required>
                </div>

                <label for="password">Kata sandi</label>
                <div class="input-wrap">
                    <input id="password" name="password" type="password" placeholder="Minimal 12 karakter" autocomplete="new-password" minlength="12" required>
                    <button class="password-toggle" type="button" data-password-toggle aria-label="Tampilkan kata sandi">Lihat</button>
                </div>

                <label for="password_confirm">Ulangi kata sandi</label>
                <div class="input-wrap">
                    <input id="password_confirm" name="password_confirm" type="password" placeholder="Masukkan ulang kata sandi" autocomplete="new-password" minlength="12" required>
                </div>

                <button class="button button-primary login-submit" type="submit">Buat akun <span aria-hidden="true">→</span></button>
            </form>

            <p class="login-footnote">Setelah akun ini dibuat, halaman penyiapan akan dinonaktifkan.</p>
        </div>
    </main>
    <script src="<?= esc(base_url('assets/js/site.js')) ?>" defer></script>
</body>
</html>
