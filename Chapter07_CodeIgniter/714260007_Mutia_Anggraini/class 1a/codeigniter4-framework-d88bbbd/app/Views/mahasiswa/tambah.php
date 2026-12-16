<?php
helper(['form', 'url']);
$errors = session()->getFlashdata('errors') ?? [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Mahasiswa | Class 1A</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-50 via-slate-50 to-sky-100 text-slate-800 antialiased">
    <nav class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8">
            <a href="<?= site_url('mahasiswa') ?>" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-sky-500 text-xs font-bold text-white">1A</span>
                <span><span class="block text-sm font-bold text-slate-900">Class 1A</span><span class="block text-xs text-slate-500">Portal Akademik</span></span>
            </a>
            <div class="flex items-center gap-3">
                <a href="<?= site_url('/') ?>" class="hidden text-sm font-semibold text-slate-600 hover:text-blue-700 sm:inline">Landing page</a>
                <a href="<?= site_url('mahasiswa') ?>" class="text-sm font-semibold text-slate-600 hover:text-blue-700">Data mahasiswa</a>
                <form action="<?= site_url('logout') ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-rose-50 hover:text-rose-700">Keluar</button>
                </form>
            </div>
        </div>
    </nav>
    <main class="mx-auto max-w-3xl px-5 py-9 sm:px-8">
        <div class="mb-7">
            <p class="mb-2 text-sm font-semibold text-blue-600">DATA AKADEMIK / MAHASISWA</p>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">Tambah mahasiswa</h1>
            <p class="mt-2 text-sm text-slate-500">Isi informasi mahasiswa berikut untuk menambahkan data baru.</p>
        </div>
        <?php if ($error = session()->getFlashdata('error')): ?>
            <div class="mb-5 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800"><?= esc($error) ?></div>
        <?php endif; ?>
        <?php if ($errors !== []): ?>
            <div class="mb-5 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <p class="font-semibold">Periksa kembali isian berikut:</p>
                <ul class="mt-1 list-inside list-disc"><?php foreach ($errors as $message): ?><li><?= esc($message) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>
        <form action="<?= site_url('mahasiswa/simpan') ?>" method="post" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
            <?= csrf_field() ?>
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="nim" class="mb-1.5 block text-sm font-medium text-slate-700">NIM <span class="text-rose-500">*</span></label>
                    <input id="nim" name="nim" value="<?= old('nim') ?>" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100" placeholder="Contoh: 2024001">
                </div>
                <div>
                    <label for="nama_mahasiswa" class="mb-1.5 block text-sm font-medium text-slate-700">Nama mahasiswa <span class="text-rose-500">*</span></label>
                    <input id="nama_mahasiswa" name="nama_mahasiswa" value="<?= old('nama_mahasiswa') ?>" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100" placeholder="Nama lengkap">
                </div>
                <div>
                    <label for="kelas" class="mb-1.5 block text-sm font-medium text-slate-700">Kelas <span class="text-rose-500">*</span></label>
                    <input id="kelas" name="kelas" value="<?= old('kelas') ?>" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100" placeholder="Contoh: 1A">
                </div>
                <div>
                    <label for="prodi" class="mb-1.5 block text-sm font-medium text-slate-700">Program studi <span class="text-rose-500">*</span></label>
                    <input id="prodi" name="prodi" value="<?= old('prodi') ?>" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100" placeholder="Nama program studi">
                </div>
                <div>
                    <label for="id_matkul" class="mb-1.5 block text-sm font-medium text-slate-700">ID mata kuliah <span class="text-rose-500">*</span></label>
                    <input id="id_matkul" name="id_matkul" value="<?= old('id_matkul') ?>" required class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100" placeholder="ID mata kuliah">
                </div>
                <div>
                    <label for="keterangan" class="mb-1.5 block text-sm font-medium text-slate-700">Keterangan</label>
                    <input id="keterangan" name="keterangan" value="<?= old('keterangan') ?>" class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100" placeholder="Opsional">
                </div>
            </div>
            <div class="mt-7 flex flex-col-reverse justify-end gap-3 border-t border-slate-100 pt-5 sm:flex-row">
                <a href="<?= site_url('mahasiswa') ?>" class="rounded-lg border border-slate-300 px-4 py-2.5 text-center text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-lg bg-gradient-to-r from-blue-600 to-sky-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:from-blue-700 hover:to-sky-600">Simpan mahasiswa</button>
            </div>
        </form>
    </main>
</body>
</html>
