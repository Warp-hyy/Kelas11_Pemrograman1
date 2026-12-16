<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Masuk ke SIAKAD untuk mengelola informasi akademik.">
    <title>Masuk | SIAKAD</title>
    <link rel="stylesheet" href="<?= base_url('css/mahasiswa.css') ?>">
</head>
<body class="auth-body">
    <main class="auth-layout">
        <aside class="auth-aside">
            <a class="brand auth-brand" href="<?= site_url('beranda') ?>">
                <span class="brand-mark">S</span>
                <span><strong>SIAKAD</strong><small>Sistem informasi akademik</small></span>
            </a>
            <div class="auth-aside-content">
                <span class="auth-kicker"><i></i> PORTAL AKADEMIK</span>
                <h1>Semua urusan<br>akademik, <span>lebih tertata.</span></h1>
                <p>Masuk ke ruang kerja akademik Anda untuk mengelola data mahasiswa dengan praktis dan aman.</p>
                <div class="auth-aside-note">
                    <span class="auth-note-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M12 3 19 6v5c0 4.5-3 7.7-7 10-4-2.3-7-5.5-7-10V6l7-3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </span>
                    <span><strong>Akses terjaga</strong><small>Dashboard hanya tersedia setelah Anda masuk.</small></span>
                </div>
            </div>
            <span class="auth-aside-footer">SIAKAD <span>·</span> Sistem informasi akademik</span>
            <div class="auth-orbit auth-orbit-one"></div>
            <div class="auth-orbit auth-orbit-two"></div>
        </aside>

        <section class="auth-main">
            <div class="auth-card">
                <a class="auth-mobile-brand brand" href="<?= site_url('beranda') ?>">
                    <span class="brand-mark">S</span>
                    <span><strong>SIAKAD</strong><small>Sistem informasi akademik</small></span>
                </a>
                <p class="auth-eyebrow">SELAMAT DATANG</p>
                <h2>Masuk ke SIAKAD</h2>
                <p class="auth-intro">Masukkan akun administrator untuk melanjutkan ke dashboard.</p>

                <?php if ($error): ?>
                    <div class="alert alert-error auth-alert" role="alert"><?= esc($error) ?></div>
                <?php endif ?>
                <?php if ($errors !== []): ?>
                    <div class="alert alert-error auth-alert" role="alert">
                        <?php foreach ($errors as $message): ?>
                            <div><?= esc($message) ?></div>
                        <?php endforeach ?>
                    </div>
                <?php endif ?>

                <form class="auth-form" method="post" action="<?= site_url('login') ?>">
                    <?= csrf_field() ?>
                    <div class="auth-field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" value="<?= esc(old('email', '')) ?>" placeholder="nama@kampus.ac.id" autocomplete="username" maxlength="190" required autofocus>
                    </div>
                    <div class="auth-field">
                        <label for="password">Kata sandi</label>
                        <input id="password" name="password" type="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                    </div>
                    <button class="button button-primary auth-submit" type="submit">Masuk ke dashboard <span aria-hidden="true">→</span></button>
                </form>

                <p class="auth-help">Belum memiliki akun? Minta administrator sistem untuk membuatkannya.</p>
                <a class="auth-home-link" href="<?= site_url('beranda') ?>">← Kembali ke beranda</a>
            </div>
            <footer class="auth-main-footer">© <?= date('Y') ?> SIAKAD</footer>
        </section>
    </main>
</body>
</html>
