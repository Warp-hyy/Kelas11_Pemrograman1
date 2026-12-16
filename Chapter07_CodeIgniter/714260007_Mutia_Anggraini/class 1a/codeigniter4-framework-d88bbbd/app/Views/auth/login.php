<?php
helper(['form', 'url']);
$error = session()->getFlashdata('error');
$username = session()->getFlashdata('loginUsername') ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Class 1A</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-100 via-slate-50 to-sky-200 text-slate-800 antialiased">
    <main class="flex min-h-screen items-center justify-center px-5 py-12">
        <div class="w-full max-w-md">
            <div class="mb-8 text-center">
                <span class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-600 to-sky-500 text-lg font-bold text-white shadow-lg shadow-blue-200">1A</span>
                <p class="text-sm font-bold tracking-widest text-blue-600">CLASS 1A</p>
                <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">Masuk ke akun admin</h1>
                <p class="mt-2 text-sm text-slate-500">Gunakan akun administrator untuk mengelola data akademik.</p>
            </div>
            <form action="<?= site_url('login') ?>" method="post" class="rounded-2xl border border-blue-100 bg-white/95 p-6 shadow-xl shadow-blue-100/60 sm:p-8">
                <?= csrf_field() ?>
                <?php if ($error): ?>
                    <div role="alert" class="mb-5 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"><?= esc($error) ?></div>
                <?php endif; ?>
                <div class="mb-5">
                    <label for="username" class="mb-1.5 block text-sm font-medium text-slate-700">Username</label>
                    <input id="username" name="username" value="<?= esc($username) ?>" required autocomplete="username" autofocus class="w-full rounded-lg border border-slate-300 px-3.5 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
                </div>
                <div class="mb-6">
                    <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Password</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" class="w-full rounded-lg border border-slate-300 px-3.5 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">
                </div>
                <button type="submit" class="w-full rounded-lg bg-gradient-to-r from-blue-600 to-sky-500 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:from-blue-700 hover:to-sky-600 focus:outline-none focus:ring-4 focus:ring-blue-200">Masuk</button>
            </form>
            <div class="mt-6 text-center">
                <a href="<?= site_url('/') ?>" class="inline-flex items-center gap-1 text-sm font-semibold text-slate-600 transition hover:text-blue-700">
                    <span aria-hidden="true">←</span> Kembali ke landing page
                </a>
                <p class="mt-3 text-xs text-slate-400">Akses terbatas untuk administrator.</p>
            </div>
        </div>
    </main>
</body>
</html>
