<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Masuk ke akun Bobobox untuk mengelola pengalaman menginapmu.">
    <title>Masuk | Bobobox</title>
    <style>
        :root {
            --ink: #16233b;
            --orange: #f47b35;
            --orange-dark: #df6222;
            --muted: #697386;
            --line: #e7eaf0;
            --cream: #fffaf5;
        }
        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 28px 16px;
            color: var(--ink);
            background:
                radial-gradient(circle at 12% 15%, rgba(244,123,53,.13), transparent 25%),
                linear-gradient(135deg, #fff 0%, var(--cream) 100%);
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }
        a { color: inherit; text-decoration: none; }
        .login-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: min(940px, 100%);
            min-height: 570px;
            overflow: hidden;
            border: 1px solid rgba(231,234,240,.9);
            border-radius: 26px;
            background: #fff;
            box-shadow: 0 28px 80px rgba(22,35,59,.12);
        }
        .welcome-panel {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            padding: 40px;
            color: #fff;
            background:
                radial-gradient(circle at 85% 20%, rgba(255,255,255,.22), transparent 24%),
                linear-gradient(145deg, #16233b, #263d5d);
        }
        .welcome-panel::after {
            position: absolute;
            right: -85px;
            bottom: -125px;
            width: 310px;
            height: 310px;
            border: 42px solid rgba(244,123,53,.8);
            border-radius: 50%;
            content: "";
        }
        .brand { display: inline-flex; align-items: center; gap: 10px; font-size: 22px; font-weight: 900; }
        .brand-mark {
            position: relative;
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: var(--orange);
            transform: rotate(-4deg);
        }
        .brand-mark::after {
            position: absolute;
            top: 7px;
            left: 7px;
            width: 14px;
            height: 14px;
            border: 4px solid #fff;
            border-radius: 50%;
            content: "";
        }
        .welcome-copy { position: relative; z-index: 1; max-width: 360px; padding-bottom: 20px; }
        .eyebrow { color: #ffc399; font-size: 12px; font-weight: 800; letter-spacing: .14em; text-transform: uppercase; }
        .welcome-copy h1 { margin: 14px 0; font-size: clamp(36px, 5vw, 54px); line-height: 1.04; letter-spacing: -2px; }
        .welcome-copy p { margin: 0; color: #d6deea; font-size: 16px; line-height: 1.7; }
        .login-panel { display: flex; align-items: center; padding: 54px; }
        .login-content { width: 100%; max-width: 370px; margin: auto; }
        .back-link { display: inline-block; margin-bottom: 38px; color: var(--muted); font-size: 14px; font-weight: 700; }
        .back-link:hover { color: var(--orange-dark); }
        .login-content h2 { margin: 0 0 8px; font-size: 34px; letter-spacing: -1.3px; }
        .intro { margin: 0 0 30px; color: var(--muted); line-height: 1.6; }
        .field { margin-bottom: 18px; }
        .field label { display: block; margin-bottom: 8px; font-size: 14px; font-weight: 800; }
        .field input {
            width: 100%;
            height: 48px;
            padding: 0 14px;
            border: 1px solid var(--line);
            border-radius: 10px;
            color: var(--ink);
            font: inherit;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }
        .field input:focus { border-color: var(--orange); box-shadow: 0 0 0 3px rgba(244,123,53,.14); }
        .form-note { min-height: 20px; margin: 0 0 14px; color: var(--muted); font-size: 13px; line-height: 1.5; }
        .submit-button {
            width: 100%;
            min-height: 48px;
            border: 0;
            border-radius: 10px;
            color: #fff;
            background: var(--orange);
            box-shadow: 0 12px 30px rgba(244,123,53,.22);
            font: inherit;
            font-weight: 800;
            cursor: pointer;
            transition: background .2s, transform .2s;
        }
        .submit-button:hover { background: var(--orange-dark); transform: translateY(-1px); }
        .demo-note { margin: 20px 0 0; color: var(--muted); font-size: 12px; line-height: 1.6; text-align: center; }
        @media (max-width: 720px) {
            .login-layout { grid-template-columns: 1fr; max-width: 480px; }
            .welcome-panel { min-height: 220px; padding: 26px; }
            .welcome-copy { padding: 35px 0 4px; }
            .welcome-copy h1 { font-size: 38px; }
            .welcome-copy p { max-width: 320px; font-size: 14px; }
            .login-panel { padding: 32px 26px; }
            .back-link { margin-bottom: 28px; }
        }
    </style>
</head>
<body>
    <main class="login-layout">
        <section class="welcome-panel" aria-label="Tentang Bobobox">
            <a class="brand" href="<?= site_url('/') ?>" aria-label="Kembali ke beranda Bobobox">
                <span class="brand-mark" aria-hidden="true"></span>
                <span>bobobox</span>
            </a>
            <div class="welcome-copy">
                <div class="eyebrow">Smart stay for everyone</div>
                <h1>Senang melihatmu kembali.</h1>
                <p>Masuk untuk melanjutkan perjalanan dan mengelola pengalaman menginapmu.</p>
            </div>
        </section>

        <section class="login-panel" aria-labelledby="login-title">
            <div class="login-content">
                <a class="back-link" href="<?= site_url('/') ?>">&larr; Kembali ke beranda</a>
                <h2 id="login-title">Masuk akun</h2>
                <p class="intro">Masukkan email dan kata sandi untuk melanjutkan.</p>

                <form id="login-form" method="post" action="<?= site_url('login') ?>">
                    <div class="field">
                        <label for="email">Email</label>
                        <input id="email" name="email" type="email" autocomplete="email" placeholder="nama@email.com" required>
                    </div>
                    <div class="field">
                        <label for="password">Kata sandi</label>
                        <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required>
                    </div>
                    <p class="form-note" id="form-note" aria-live="polite"></p>
                    <button class="submit-button" type="submit">Masuk</button>
                </form>

                <p class="demo-note">Halaman ini merupakan tampilan demo. Fitur autentikasi belum dihubungkan.</p>
            </div>
        </section>
    </main>
    <script>
        document.querySelector('#login-form').addEventListener('submit', (event) => {
            event.preventDefault();
            document.querySelector('#form-note').textContent =
                'Autentikasi belum tersedia pada demo ini. Data akun tidak dikirim.';
            document.querySelector('#password').value = '';
        });
    </script>
</body>
</html>
