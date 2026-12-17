<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — Academy</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        :root { --bg: #f8f9fa; --surface: #ffffff; --accent: #0d7377; --border: #e2e8f0; --text: #1a1a1a; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); display: flex; min-height: 100vh; }
        aside { width: 240px; background: var(--surface); border-right: 1px solid var(--border); padding: 2rem 1.5rem; overflow-y: auto; }
        .logo { font-size: 1.3rem; font-weight: 700; color: var(--accent); margin-bottom: 2rem; }
        nav ul { list-style: none; }
        nav li { margin-bottom: 0.5rem; }
        nav a { display: block; padding: 0.75rem 1rem; color: #64748b; text-decoration: none; border-radius: 8px; transition: all 0.2s; }
        nav a:hover, nav a.active { background: #f0f9f9; color: var(--accent); }
        main { flex: 1; padding: 2rem; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; }
        .header h1 { font-size: 1.8rem; }
        .user-menu { display: flex; align-items: center; gap: 1rem; }
        .btn-logout { padding: 0.6rem 1.2rem; background: transparent; border: 1px solid var(--border); border-radius: 8px; color: var(--accent); cursor: pointer; font-weight: 600; text-decoration: none; transition: all 0.2s; }
        .btn-logout:hover { border-color: var(--accent); background: #f0f9f9; }
        .table-wrap { background: var(--surface); border: 1px solid var(--border); border-radius: 12px; overflow: hidden; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; padding: 1rem; text-align: left; font-size: 0.85rem; font-weight: 600; color: #64748b; border-bottom: 1px solid var(--border); text-transform: uppercase; letter-spacing: 0.5px; }
        td { padding: 1rem; border-bottom: 1px solid var(--border); }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #f8f9fa; }
        .level-badge { display: inline-block; padding: 0.4rem 0.8rem; background: #e6f7f7; color: var(--accent); border-radius: 6px; font-size: 0.85rem; font-weight: 500; }
        .empty { text-align: center; padding: 3rem; color: #64748b; }
        @media (max-width: 768px) {
            body { flex-direction: column; }
            aside { width: 100%; border-right: none; border-bottom: 1px solid var(--border); }
            main { padding: 1.5rem; }
            .header { flex-direction: column; gap: 1rem; align-items: flex-start; }
        }
    </style>
</head>
<body>
    <aside>
        <div class="logo">academy</div>
        <nav>
            <ul>
                <li><a href="/dashboard" class="active">Dashboard</a></li>
                <li><a href="#">Kursus Saya</a></li>
                <li><a href="#">Riwayat</a></li>
                <li><a href="#">Pengaturan</a></li>
            </ul>
        </nav>
    </aside>
    
    <main>
        <div class="header">
            <h1>Selamat datang, <?= htmlspecialchars($user['full_name'] ?? 'Pelajar') ?>!</h1>
            <div class="user-menu">
                <a href="/auth/logout" class="btn-logout">Keluar</a>
            </div>
        </div>
        
        <div class="table-wrap">
            <?php if (!empty($bahasa)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Bahasa Pemrograman</th>
                            <th>Level Kesulitan</th>
                            <th>Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bahasa as $item): ?>
                        <tr>
                            <td style="font-weight: 600;"><?= htmlspecialchars($item['nama']) ?></td>
                            <td><span class="level-badge">Level <?= htmlspecialchars($item['level']) ?></span></td>
                            <td style="color: #64748b;"><?= htmlspecialchars($item['keterangan']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty">
                    <p>Belum ada jalur pembelajaran. Hubungi administrator untuk membuat jalur pembelajaran terlebih dahulu.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>