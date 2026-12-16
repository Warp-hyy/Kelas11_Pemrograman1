<?php
helper('url');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Class 1A | Portal Akademik</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-sky-100 text-slate-800 antialiased">
    <nav class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8">
            <a href="<?= site_url('/') ?>" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-sky-500 text-xs font-bold text-white shadow-sm">1A</span>
                <span>
                    <span class="block text-sm font-bold tracking-wide text-slate-900">Class 1A</span>
                    <span class="block text-xs text-slate-500">Portal Akademik</span>
                </span>
            </a>
            <a href="<?= site_url('login') ?>" class="rounded-lg bg-gradient-to-r from-blue-600 to-sky-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:from-blue-700 hover:to-sky-600">
                Masuk Admin
            </a>
        </div>
    </nav>

    <main>
        <section class="relative overflow-hidden">
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-20 sm:px-8 sm:py-28 lg:grid-cols-2">
                <div>
                    <span class="inline-flex rounded-full border border-blue-100 bg-blue-50 px-3 py-1 text-xs font-semibold tracking-wide text-blue-700">
                        PORTAL ADMINISTRASI AKADEMIK
                    </span>
                    <h1 class="mt-6 max-w-2xl text-4xl font-bold tracking-tight text-slate-900 sm:text-5xl">
                        Kelola informasi akademik dengan lebih mudah.
                    </h1>
                    <p class="mt-5 max-w-xl text-base leading-7 text-slate-600">
                        Class 1A membantu administrator mengelola data mahasiswa dan informasi akademik melalui satu portal yang praktis.
                    </p>
                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="<?= site_url('login') ?>" class="inline-flex items-center justify-center rounded-lg bg-gradient-to-r from-blue-600 to-sky-500 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:from-blue-700 hover:to-sky-600">
                            Masuk ke Dashboard
                        </a>
                        <a href="#fitur" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                            Pelajari lebih lanjut
                        </a>
                    </div>
                </div>

                <div class="rounded-3xl border border-blue-100 bg-white/90 p-6 shadow-xl shadow-blue-100/60 backdrop-blur sm:p-8">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-5">
                        <div>
                            <p class="text-sm font-semibold text-slate-900">Portal Class 1A</p>
                            <p class="mt-1 text-xs text-slate-500">Administrasi akademik</p>
                        </div>
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-blue-100 to-sky-200 text-sm font-bold text-blue-700">1A</span>
                    </div>
                    <div class="space-y-4 pt-5">
                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-xs font-medium text-slate-500">PORTAL ADMIN</p>
                            <p class="mt-1 font-semibold text-slate-900">Akses data dalam satu tempat</p>
                        </div>
                        <div class="rounded-xl bg-gradient-to-r from-blue-50 to-sky-100 p-4">
                            <p class="text-xs font-medium text-blue-600">DATA MAHASISWA</p>
                            <p class="mt-1 font-semibold text-slate-900">Kelola informasi akademik</p>
                        </div>
                        <a href="<?= site_url('login') ?>" class="flex items-center justify-between rounded-xl bg-gradient-to-r from-blue-600 to-sky-500 p-4 text-white transition hover:from-blue-700 hover:to-sky-600">
                            <span>
                                <span class="block text-xs text-blue-100">Siap melanjutkan?</span>
                                <span class="mt-1 block font-semibold">Buka dashboard admin</span>
                            </span>
                            <span aria-hidden="true" class="text-xl">→</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <section id="fitur" class="border-y border-slate-200 bg-white">
            <div class="mx-auto max-w-7xl px-5 py-16 sm:px-8">
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold text-blue-600">TENTANG CLASS 1A</p>
                    <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Administrasi akademik lebih teratur</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-600">Gunakan portal admin untuk mengakses fitur pengelolaan akademik yang tersedia.</p>
                </div>
                <div class="mt-8 grid gap-5 md:grid-cols-3">
                    <article class="rounded-2xl border border-slate-200 p-6">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-blue-100 to-sky-200 font-bold text-blue-700">01</span>
                        <h3 class="mt-4 font-semibold text-slate-900">Data mahasiswa</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Lihat dan kelola informasi mahasiswa dari dashboard admin.</p>
                    </article>
                    <article class="rounded-2xl border border-slate-200 p-6">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-blue-100 to-sky-200 font-bold text-blue-700">02</span>
                        <h3 class="mt-4 font-semibold text-slate-900">Informasi akademik</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Kelola informasi kelas, program studi, dan mata kuliah.</p>
                    </article>
                    <article class="rounded-2xl border border-slate-200 p-6">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-blue-100 to-sky-200 font-bold text-blue-700">03</span>
                        <h3 class="mt-4 font-semibold text-slate-900">Akses admin</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-600">Masuk dengan akun administrator untuk mengakses pengelolaan data.</p>
                    </article>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-slate-50">
        <div class="mx-auto flex max-w-7xl flex-col gap-2 px-5 py-6 text-xs text-slate-500 sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <span class="font-semibold text-slate-700">Class 1A</span>
            <span>Portal administrasi akademik</span>
        </div>
    </footer>
</body>
</html>
