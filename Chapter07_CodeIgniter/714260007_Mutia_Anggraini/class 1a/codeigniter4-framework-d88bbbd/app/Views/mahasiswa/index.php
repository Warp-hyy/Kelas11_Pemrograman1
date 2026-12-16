<?php
helper(['form', 'url']);
$mahasiswa = $mahasiswa ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mahasiswa | Class 1A</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-50 via-slate-50 to-sky-100 text-slate-800 antialiased">
    <nav class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8">
            <a href="<?= site_url('mahasiswa') ?>" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-sky-500 text-xs font-bold text-white shadow-sm">1A</span>
                <span>
                    <span class="block text-sm font-bold tracking-wide text-slate-900">Class 1A</span>
                    <span class="block text-xs text-slate-500">Portal Akademik</span>
                </span>
            </a>
            <div class="flex items-center gap-3">
                <a href="<?= site_url('/') ?>" class="hidden rounded-lg px-3 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 hover:text-blue-700 sm:inline-flex">Landing page</a>
                <span class="hidden rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700 sm:inline-flex">ADMINISTRASI AKADEMIK</span>
                <span class="hidden text-sm font-medium text-slate-600 md:inline"><?= esc(session()->get('username')) ?></span>
                <form action="<?= site_url('logout') ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 transition hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="mx-auto max-w-7xl px-5 py-9 sm:px-8">
        <div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-2 text-sm font-semibold text-blue-600">DATA AKADEMIK</p>
                <h1 class="text-3xl font-bold tracking-tight text-slate-900">Mahasiswa</h1>
                <p class="mt-2 text-sm text-slate-500">Kelola informasi mahasiswa dan mata kuliah dalam satu tempat.</p>
            </div>
            <a href="<?= site_url('mahasiswa/tambah') ?>" class="inline-flex items-center justify-center gap-2 rounded-lg bg-gradient-to-r from-blue-600 to-sky-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:from-blue-700 hover:to-sky-600">
                <span class="text-lg leading-none">+</span> Tambah mahasiswa
            </a>
        </div>

        <?php if ($success = session()->getFlashdata('success')): ?>
            <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800"><?= esc($success) ?></div>
        <?php endif; ?>
        <?php if ($error = session()->getFlashdata('error')): ?>
            <div class="mb-5 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"><?= esc($error) ?></div>
        <?php endif; ?>

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex flex-col gap-1 border-b border-slate-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h2 class="font-semibold text-slate-900">Daftar mahasiswa</h2>
                    <p class="mt-1 text-sm text-slate-500">Total <?= count($mahasiswa) ?> mahasiswa terdaftar</p>
                </div>
                <span class="w-fit rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">Tahun akademik aktif</span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5 font-semibold sm:px-6">Mahasiswa</th>
                            <th class="px-5 py-3.5 font-semibold">Kelas</th>
                            <th class="px-5 py-3.5 font-semibold">Program studi</th>
                            <th class="px-5 py-3.5 font-semibold">ID mata kuliah</th>
                            <th class="px-5 py-3.5 font-semibold">Keterangan</th>
                            <th class="px-5 py-3.5 text-right font-semibold sm:px-6">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if ($mahasiswa === []): ?>
                            <tr>
                                <td colspan="6" class="px-6 py-14 text-center">
                                    <p class="font-semibold text-slate-700">Belum ada data mahasiswa</p>
                                    <p class="mt-1 text-sm text-slate-500">Tambahkan mahasiswa untuk mulai mengelola data akademik.</p>
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($mahasiswa as $mhs): ?>
                                <tr class="transition hover:bg-slate-50/80">
                                    <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                        <span class="block font-semibold text-slate-900"><?= esc($mhs['nama_mahasiswa']) ?></span>
                                        <span class="mt-1 block text-xs text-slate-500">NIM <?= esc($mhs['nim']) ?></span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600"><?= esc($mhs['kelas']) ?></td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600"><?= esc($mhs['prodi']) ?></td>
                                    <td class="whitespace-nowrap px-5 py-4 text-slate-600"><?= esc($mhs['id_matkul']) ?></td>
                                    <td class="max-w-xs px-5 py-4 text-slate-600"><?= esc($mhs['keterangan'] ?? '') ?></td>
                                    <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                        <div class="flex justify-end gap-2">
                                            <a href="<?= site_url('mahasiswa/' . rawurlencode((string) $mhs['nim']) . '/edit') ?>" class="rounded-md border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700">Edit</a>
                                            <form action="<?= site_url('mahasiswa/' . rawurlencode((string) $mhs['nim']) . '/hapus') ?>" method="post" onsubmit="return confirm('Hapus data mahasiswa ini?')">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="rounded-md border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-700 transition hover:bg-rose-50">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
        <p class="mt-5 text-center text-xs text-slate-400">Class 1A · Portal administrasi akademik</p>
    </main>
</body>
</html>
