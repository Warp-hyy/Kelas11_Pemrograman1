<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard — Academy</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg-dark: #0a0e27;
            --bg-card: #1a1f3a;
            --accent: #00ffcc;
            --text-primary: #e6e9f0;
            --text-secondary: #a0a9b8;
            --border: #2a3550;
        }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: linear-gradient(135deg, var(--bg-dark) 0%, #0f1535 100%);
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
        }

        /* Header */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
            border-bottom: 1px solid var(--border);
        }

        .logo {
            font-family: 'JetBrains Mono', monospace;
            font-weight: 600;
            font-size: 1.5rem;
        }

        .logo span {
            color: var(--accent);
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .user-info {
            text-align: right;
        }

        .user-name {
            font-weight: 600;
            color: var(--text-primary);
        }

        .user-role {
            font-size: 0.85rem;
            color: var(--text-secondary);
        }

        .btn-logout {
            padding: 0.6rem 1.2rem;
            background: transparent;
            color: var(--accent);
            border: 1px solid var(--accent);
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-logout:hover {
            background: rgba(0, 255, 204, 0.1);
        }

        /* Main Content */
        main {
            max-width: 1200px;
            margin: 0 auto;
            padding: 3rem 2rem;
        }

        .greeting {
            margin-bottom: 3rem;
        }

        .greeting h1 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .greeting p {
            color: var(--text-secondary);
            font-size: 1.1rem;
        }

        .greeting .accent {
            color: var(--accent);
        }

        /* Section */
        .section-title {
            font-family: 'JetBrains Mono', monospace;
            font-weight: 600;
            font-size: 1.3rem;
            margin-top: 2rem;
            margin-bottom: 1.5rem;
            color: var(--accent);
        }

        /* Table */
        .table-wrap {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th, td {
            padding: 1rem 1.25rem;
            text-align: left;
        }

        th {
            font-size: 0.85rem;
            color: var(--text-secondary);
            font-weight: 600;
            border-bottom: 2px solid var(--border);
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
        }

        tbody tr:last-child {
            border-bottom: none;
        }

        tbody tr:hover {
            background: rgba(0, 255, 204, 0.08);
        }

        .level-badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            background: rgba(0, 255, 204, 0.15);
            color: var(--accent);
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .order-num {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.2rem;
            height: 2.2rem;
            background: rgba(0, 255, 204, 0.15);
            border-radius: 50%;
            color: var(--accent);
            font-weight: 600;
            font-family: 'JetBrains Mono', monospace;
        }

        .empty {
            padding: 2rem;
            text-align: center;
            color: var(--text-secondary);
        }

        .alert {
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            border: 1px solid var(--border);
        }

        .alert-success {
            background: rgba(81, 207, 102, 0.1);
            border-color: rgba(81, 207, 102, 0.3);
            color: #81c76d;
        }

        /* Responsive */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }

            .user-menu {
                width: 100%;
                justify-content: center;
            }

            .user-info {
                text-align: center;
            }

            .greeting h1 {
                font-size: 1.5rem;
            }

            main {
                padding: 1.5rem;
            }
        }

        :focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 4px;
        }
    </style>
</head>
<body>
    <header>
        <div class="logo">aca<span>demy</span></div>
        <div class="user-menu">
            <div class="user-info">
                <div class="user-name"><?= htmlspecialchars($user['full_name'] ?? 'Pengguna') ?></div>
                <div class="user-role">Pelajar</div>
            </div>
            <a href="/auth/logout" class="btn-logout">Logout</a>
        </div>
    </header>

    <main>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <div class="greeting">
            <h1>Selamat datang, <span class="accent"><?= htmlspecialchars($user['full_name'] ?? 'Pelajar') ?></span>!</h1>
            <p>Lanjutkan perjalanan belajar Anda dengan mempelajari berbagai bahasa pemrograman</p>
        </div>

        <div class="section-title">📚 Jalur Pembelajaran Anda</div>
        
        <div class="table-wrap">
            <?php if (!empty($bahasa)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Urutan</th>
                            <th>Nama Bahasa</th>
                            <th>Level Kesulitan</th>
                            <th>Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bahasa as $item): ?>
                            <tr>
                                <td>
                                    <span class="order-num"><?= htmlspecialchars($item['urutan']) ?></span>
                                </td>
                                <td style="font-weight: 600;">
                                    <?= htmlspecialchars($item['nama']) ?>
                                </td>
                                <td>
                                    <span class="level-badge">Level <?= htmlspecialchars($item['level']) ?></span>
                                </td>
                                <td style="color: var(--text-secondary);">
                                    <?= htmlspecialchars($item['keterangan']) ?>
                                </td>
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
