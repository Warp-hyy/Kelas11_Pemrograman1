<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Masuk ke platform logistik Lintas.">
    <title>Masuk — Lintas</title>
    <link rel="stylesheet" href="<?= esc(base_url('assets/css/site.css')) ?>">
</head>
<body class="login-page">
    <main class="login-layout">
        <section class="login-aside">
            <a class="brand login-brand" href="<?= esc(site_url('/')) ?>">
                <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 32 32" fill="none"><path d="M4 10.5 16 4l12 6.5v11L16 28 4 21.5v-11Z" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/><path d="m10 13.5 6 3.2 6-3.2M16 17v7" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                <span>lintas<span class="brand-dot">.</span></span>
            </a>
            <div class="login-aside-content">
                <span class="eyebrow"><span class="eyebrow-dot"></span> Satu ruang untuk seluruh operasional</span>
                <h1>Setiap perjalanan<br>dimulai dari <span>sini.</span></h1>
                <p>Masuk dan lanjutkan mengelola pengiriman, armada, dan tim Anda dengan lebih mudah.</p>
                <div class="login-aside-art" aria-hidden="true">
                    <div class="aside-route route-a"></div><div class="aside-route route-b"></div>
                    <span class="aside-point point-a"></span><span class="aside-point point-b"></span><span class="aside-point point-c"></span>
                    <div class="aside-package">▰</div>
                    <div class="aside-status"><span class="status-check">✓</span><span><strong>Pengiriman terkendali</strong><small>Semua rute dalam pantauan</small></span></div>
                </div>
            </div>
            <span class="aside-caption">Logistik yang bergerak bersama Anda.</span>
        </section>

        <section class="login-main">
            <div class="login-card">
                <a class="back-link" href="<?= esc(site_url('/')) ?>"><span aria-hidden="true">←</span> Kembali ke beranda</a>
                <div class="login-heading">
                    <span class="login-mobile-mark">lintas<span class="brand-dot">.</span></span>
                    <h2>Selamat datang kembali</h2>
                    <p>Masukkan detail akun Anda untuk melanjutkan.</p>
                </div>

                <?php if (isset($notice)): ?>
                    <div class="form-notice" role="status"><?= esc($notice) ?></div>
                <?php endif; ?>
                <?php if (! empty($errors)): ?>
                    <div class="form-notice" role="alert">
                        <?php foreach ($errors as $error): ?>
                            <p><?= esc($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <form class="login-form" action="<?= esc(site_url('login')) ?>" method="post">
                    <?= csrf_field() ?>
                    <label for="email">Email</label>
                    <div class="input-wrap">
                        <span class="input-icon" aria-hidden="true">@</span>
                        <input id="email" name="email" type="email" placeholder="nama@perusahaan.com" autocomplete="username" value="<?= esc($email ?? '') ?>" required>
                    </div>

                    <div class="password-label">
                        <label for="password">Kata sandi</label>
                        <a href="#login-help" class="muted-link" aria-label="Bantuan lupa kata sandi">Lupa kata sandi?</a>
                    </div>
                    <div class="input-wrap">
                        <span class="input-icon lock-icon" aria-hidden="true">▣</span>
                        <input id="password" name="password" type="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                        <button class="password-toggle" type="button" data-password-toggle aria-label="Tampilkan kata sandi">Lihat</button>
                    </div>

                    <label class="remember-option"><input type="checkbox" name="remember"><span class="custom-checkbox" aria-hidden="true"></span> Ingat saya</label>
                    <button class="button button-primary login-submit" type="submit">Masuk <span aria-hidden="true">→</span></button>
                </form>

                <div class="login-divider"><span></span><small>Akses aman untuk tim Anda</small><span></span></div>
                <p class="login-help" id="login-help">Butuh bantuan? <a href="mailto:dukungan@lintas.id">Hubungi tim dukungan</a></p>
                <?php if (! empty($setupAvailable)): ?>
                    <p class="login-setup-link"><a href="<?= esc(site_url('setup')) ?>">Belum ada akun? Buat akun awal</a></p>
                <?php endif; ?>
                <p class="login-footnote">Dengan masuk, Anda menyetujui ketentuan layanan dan kebijakan privasi kami.</p>
            </div>
        </section>
    </main>
    <script src="<?= esc(base_url('assets/js/site.js')) ?>" defer></script>
</body>
</html>
