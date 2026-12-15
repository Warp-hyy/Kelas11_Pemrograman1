<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Admin | SIAKAD</title>
    <style {csp-style-nonce}>
        :root { --ink: #173a35; --muted: #71817c; --paper: #f3f6f2; --line: #e1e9e3; --green: #237b63; --lime: #d3e56b; --coral: #d65f4e; }
        * { box-sizing: border-box; }
        body { min-height: 100vh; display: grid; place-items: center; margin: 0; padding: 24px; background: radial-gradient(circle at 85% 12%, #e5edd8 0, transparent 30%), var(--paper); color: var(--ink); font-family: "Trebuchet MS", "Segoe UI", sans-serif; }
        .setup { width: min(470px, 100%); padding: 38px; border: 1px solid var(--line); border-top: 4px solid var(--green); border-radius: 7px; background: #fff; box-shadow: 0 22px 65px rgba(20, 52, 45, .1); }
        .brand { display: flex; align-items: center; gap: 11px; margin-bottom: 34px; }
        .brand-mark { width: 38px; height: 38px; display: grid; place-items: center; border-radius: 11px 11px 11px 3px; background: var(--ink); color: var(--lime); font: 700 19px Georgia, serif; }
        .brand-name { font: 20px Georgia, serif; }
        .brand-caption { margin-top: 4px; color: var(--muted); font-size: 10px; text-transform: uppercase; }
        h1 { margin: 0; font: 400 29px Georgia, serif; }
        .intro { margin: 8px 0 25px; color: var(--muted); font-size: 12px; line-height: 1.6; }
        .field { margin-bottom: 15px; }
        label { display: block; margin-bottom: 7px; color: #435b51; font-size: 11px; font-weight: 700; }
        input { width: 100%; min-height: 42px; padding: 0 11px; border: 1px solid #d5e0d8; border-radius: 4px; color: var(--ink); font: inherit; outline: none; }
        input:focus { border-color: var(--green); box-shadow: 0 0 0 3px rgba(35, 123, 99, .12); }
        button { width: 100%; min-height: 44px; margin-top: 6px; border: 0; border-radius: 4px; background: var(--green); color: #fff; font: 700 12px "Trebuchet MS", sans-serif; cursor: pointer; }
        button:hover { background: #155947; }
        .errors { margin: 0 0 17px; padding: 11px 13px 11px 30px; border-left: 3px solid var(--coral); background: #fbefec; color: #8c3d32; font-size: 11px; line-height: 1.6; }
        @media (max-width: 480px) { body { padding: 0; background: #fff; } .setup { min-height: 100vh; padding: 28px 23px; border: 0; border-radius: 0; box-shadow: none; } }
    </style>
</head>
<body>
<main class="setup">
    <div class="brand"><div class="brand-mark">S</div><div><div class="brand-name">SIAKAD</div><div class="brand-caption">Setup awal</div></div></div>
    <h1>Buat akun admin</h1>
    <p class="intro">Akun admin pertama ini diperlukan untuk membuka dan mengelola SIAKAD.</p>
    <?php if ($error): ?><div class="errors" role="alert"><?= esc($error) ?></div><?php endif ?>
    <?php if ($errors !== []): ?><ul class="errors" role="alert"><?php foreach ($errors as $message): ?><li><?= esc($message) ?></li><?php endforeach ?></ul><?php endif ?>
    <form method="post" action="<?= esc(site_url('setup'), 'attr') ?>">
        <?= csrf_field() ?>
        <div class="field"><label for="name">Nama lengkap</label><input id="name" name="name" value="<?= esc(old('name'), 'attr') ?>" maxlength="100" autocomplete="name" required></div>
        <div class="field"><label for="email">Email</label><input id="email" name="email" type="email" value="<?= esc(old('email'), 'attr') ?>" maxlength="190" autocomplete="email" required></div>
        <div class="field"><label for="password">Kata sandi</label><input id="password" name="password" type="password" minlength="10" maxlength="72" autocomplete="new-password" required></div>
        <div class="field"><label for="password_confirmation">Ulangi kata sandi</label><input id="password_confirmation" name="password_confirmation" type="password" minlength="10" maxlength="72" autocomplete="new-password" required></div>
        <button type="submit">Buat admin dan masuk</button>
    </form>
</main>
</body>
</html>