<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Database Academy — Jalur Belajar Bahasa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;700&family=Lexend:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink: #1b2a41;
            --paper: #eef3f8;
            --card: #ffffff;
            --line: #c9d6e3;
            --blue: #2f5bea;
            --mint: #22a67a;
            --muted: #5a6b80;
        }
        @media (prefers-color-scheme: dark) {
            :root {
                --ink: #e6edf5; --paper: #121a26; --card: #1a2433;
                --line: #2c3a4f; --blue: #6c8cff; --mint: #3ccf9a; --muted: #93a3b8;
            }
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Lexend', system-ui, sans-serif;
            background: var(--paper); color: var(--ink); line-height: 1.6;
        }
        a { color: inherit; }
        :focus-visible { outline: 3px solid var(--blue); outline-offset: 3px; }

        /* Navbar */
        nav {
            display: flex; justify-content: space-between; align-items: center;
            max-width: 1100px; margin: 0 auto; padding: 1.25rem 1.5rem;
        }
        .logo { font-family: 'Space Grotesk', sans-serif; font-weight: 700; font-size: 1.25rem; }
        .logo span { color: var(--blue); }
        nav a.btn-nav { text-decoration: none; font-weight: 600; color: var(--blue); }

        /* Hero: jalur belajar sebagai tangga */
        .hero {
            max-width: 1100px; margin: 0 auto; padding: 3rem 1.5rem 4rem;
            display: grid; grid-template-columns: 1.1fr 1fr; gap: 3rem; align-items: center;
        }
        .hero h1 {
            font-family: 'Space Grotesk', sans-serif; font-size: clamp(2.2rem, 5vw, 3.6rem);
            line-height: 1.1; letter-spacing: -0.02em; margin-bottom: 1rem;
        }
        .hero p { color: var(--muted); max-width: 46ch; margin-bottom: 2rem; }
        .btn {
            display: inline-block; background: var(--blue); color: #fff; text-decoration: none;
            padding: .85rem 1.6rem; border-radius: 10px; font-weight: 600;
        }
        .ladder { display: flex; flex-direction: column-reverse; gap: .5rem; }
        .step {
            background: var(--card); border: 1px solid var(--line); border-radius: 8px;
            padding: .6rem 1rem; font-family: 'Space Grotesk', sans-serif; font-weight: 500;
            display: flex; justify-content: space-between;
        }
        .step small { color: var(--muted); font-weight: 400; }

        /* Tabel */
        .data { max-width: 1100px; margin: 0 auto; padding: 2rem 1.5rem 5rem; }
        .data h2 { font-family: 'Space Grotesk', sans-serif; font-size: 1.8rem; margin-bottom: .25rem; }
        .data > p { color: var(--muted); margin-bottom: 1.5rem; }
        .search {
            width: 100%; max-width: 360px; padding: .7rem 1rem; margin-bottom: 1rem;
            border: 1px solid var(--line); border-radius: 10px; background: var(--card);
            color: var(--ink); font: inherit;
        }
        .table-wrap {
            overflow-x: auto; background: var(--card);
            border: 1px solid var(--line); border-radius: 14px;
        }
        table { width: 100%; border-collapse: collapse; min-width: 600px; }
        th, td { padding: 1rem 1.25rem; text-align: left; }
        th { font-size: .85rem; color: var(--muted); font-weight: 600; border-bottom: 2px solid var(--line); }
        tbody tr { border-bottom: 1px solid var(--line); }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: color-mix(in srgb, var(--blue) 6%, transparent); }
        .urutan {
            display: inline-grid; place-items: center; width: 2rem; height: 2rem;
            border-radius: 50%; background: var(--blue); color: #fff; font-weight: 600;
        }
        .nama { font-family: 'Space Grotesk', sans-serif; font-weight: 700; }
        .level {
            display: inline-block; padding: .2rem .7rem; border-radius: 999px; font-size: .85rem;
            background: color-mix(in srgb, var(--mint) 15%, transparent); color: var(--mint); font-weight: 600;
        }
        .empty { padding: 2rem; text-align: center; color: var(--muted); }

        footer { text-align: center; padding: 2rem; color: var(--muted); font-size: .9rem; border-top: 1px solid var(--line); }

        @media (max-width: 800px) {
            .hero { grid-template-columns: 1fr; padding-top: 1.5rem; }
        }
    </style>
</head>
<body>

<nav>
    <div class="logo">Database<span>Academy</span></div>
    <a class="btn-nav" href="#data">Lihat jalur belajar</a>
</nav>

<header class="hero">
    <div>
        <h1>Belajar pemrograman satu anak tangga sekali waktu.</h1>
        <p>Mulai dari bahasa yang paling ramah pemula, lalu naik level sampai ke bahasa tingkat lanjut. Semua urutan sudah disusun supaya kamu tidak bingung harus mulai dari mana.</p>
        <a class="btn" href="#data">Mulai dari bahasa pertama</a>
    </div>
    <div class="ladder" aria-hidden="true">
        <?php foreach (array_slice($bahasa, 0, 5) as $row) : ?>
            <div class="step">
                <?= esc($row['nama']) ?>
                <small><?= esc($row['level']) ?></small>
            </div>
        <?php endforeach; ?>
    </div>
</header>

<main class="data" id="data">
    <h2>Jalur belajar bahasa</h2>
    <p><?= count($bahasa) ?> bahasa, diurutkan dari yang paling dasar.</p>

    <input class="search" type="search" id="cari" placeholder="Cari bahasa…" aria-label="Cari bahasa">

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Urutan</th>
                    <th>Nama</th>
                    <th>Level</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody id="tabel">
                <?php if (empty($bahasa)) : ?>
                    <tr><td colspan="4" class="empty">Belum ada data bahasa. Tambahkan lewat database.</td></tr>
                <?php endif; ?>
                <?php foreach ($bahasa as $row) : ?>
                <tr>
                    <td><span class="urutan"><?= esc($row['urutan']) ?></span></td>
                    <td class="nama"><?= esc($row['nama']) ?></td>
                    <td><span class="level"><?= esc($row['level']) ?></span></td>
                    <td><?= esc($row['keterangan']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</main>

<footer>&copy; <?= date('Y') ?> Database Academy</footer>

<script>
    // Pencarian langsung di tabel
    document.getElementById('cari').addEventListener('input', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#tabel tr').forEach(tr => {
            tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });
</script>
</body>
</html>