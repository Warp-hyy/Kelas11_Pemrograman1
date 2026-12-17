<?php
session_start();

// Redirect ke login jika belum login
if (!isset($_SESSION['user_id'])) {
    header('Location: simple_login.php');
    exit;
}

$username = $_SESSION['username'] ?? 'User';
$full_name = $_SESSION['full_name'] ?? 'User';

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: simple_login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Belajar Bahasa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f8f9fa;
            min-height: 100vh;
            color: #1a1a1a;
        }
        
        .layout {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            width: 240px;
            background: #ffffff;
            border-right: 1px solid #e2e8f0;
            padding: 24px 16px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        
        .sidebar-logo {
            font-size: 18px;
            font-weight: 600;
            color: #0d7377;
            margin-bottom: 32px;
            padding: 0 8px;
        }
        
        .sidebar-menu {
            list-style: none;
        }
        
        .sidebar-menu li {
            margin-bottom: 4px;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            color: #64748b;
            text-decoration: none;
            font-size: 14px;
            border-radius: 8px;
            transition: all 0.2s;
        }
        
        .sidebar-menu a:hover {
            background: #f1f5f9;
            color: #0d7377;
        }
        
        .sidebar-menu a.active {
            background: #e6f7f7;
            color: #0d7377;
            font-weight: 500;
        }
        
        .menu-icon {
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 240px;
            padding: 32px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }
        
        .header h1 {
            font-size: 24px;
            font-weight: 600;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: #0d7377;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 14px;
        }
        
        .user-name {
            font-size: 14px;
            font-weight: 500;
        }
        
        .logout-btn {
            padding: 8px 16px;
            background: transparent;
            border: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 13px;
            cursor: pointer;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.2s;
        }
        
        .logout-btn:hover {
            border-color: #0d7377;
            color: #0d7377;
        }
        
        /* Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }
        
        .stat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 20px;
            border-radius: 12px;
        }
        
        .stat-card h3 {
            font-size: 12px;
            color: #64748b;
            font-weight: 500;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .stat-card .value {
            font-size: 28px;
            font-weight: 600;
            color: #1a1a1a;
        }
        
        .stat-card .change {
            font-size: 12px;
            margin-top: 4px;
        }
        
        .stat-card .change.up {
            color: #059669;
        }
        
        .stat-card .change.down {
            color: #dc2626;
        }
        
        /* Courses Table */
        .section-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 16px;
        }
        
        .courses-table {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        
        th {
            background: #f8f9fa;
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        td {
            font-size: 14px;
        }
        
        tr:last-child td {
            border-bottom: none;
        }
        
        tr:hover td {
            background: #f8f9fa;
        }
        
        .course-name {
            font-weight: 500;
        }
        
        .course-level {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .level.beginner {
            background: #e6f7f7;
            color: #0d7377;
        }
        
        .level.intermediate {
            background: #fef3c7;
            color: #d97706;
        }
        
        .level.advanced {
            background: #fce7f3;
            color: #db2777;
        }
        
        .progress-bar {
            width: 100px;
            height: 6px;
            background: #e2e8f0;
            border-radius: 3px;
            overflow: hidden;
        }
        
        .progress-bar .fill {
            height: 100%;
            background: #0d7377;
            border-radius: 3px;
        }
        
        .action-btn {
            padding: 6px 16px;
            background: #0d7377;
            border: none;
            color: white;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            border-radius: 6px;
            transition: all 0.2s;
        }
        
        .action-btn:hover {
            background: #0a5a63;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .header {
                flex-direction: column;
                gap: 16px;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="layout">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-logo">belajar.bahasa</div>
            <ul class="sidebar-menu">
                <li>
                    <a href="#" class="active">
                        <span class="menu-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="7" height="7"></rect>
                                <rect x="14" y="3" width="7" height="7"></rect>
                                <rect x="14" y="14" width="7" height="7"></rect>
                                <rect x="3" y="14" width="7" height="7"></rect>
                            </svg>
                        </span>
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="#">
                        <span class="menu-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                            </svg>
                        </span>
                        Kursus Saya
                    </a>
                </li>
                <li>
                    <a href="#">
                        <span class="menu-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                        </span>
                        Riwayat
                    </a>
                </li>
                <li>
                    <a href="#">
                        <span class="menu-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                            </svg>
                        </span>
                        Notifikasi
                    </a>
                </li>
                <li>
                    <a href="#">
                        <span class="menu-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="3"></circle>
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                            </svg>
                        </span>
                        Pengaturan
                    </a>
                </li>
            </ul>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <div class="header">
                <h1>Selamat datang, <?php echo htmlspecialchars($full_name); ?>!</h1>
                <div class="user-info">
                    <div class="user-avatar"><?php echo strtoupper(substr($full_name, 0, 1)); ?></div>
                    <span class="user-name"><?php echo htmlspecialchars($full_name); ?></span>
                    <a href="?action=logout" class="logout-btn">Keluar</a>
                </div>
            </div>
            
            <!-- Stats -->
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Kursus</h3>
                    <div class="value">6</div>
                    <div class="change up">+2 bulan ini</div>
                </div>
                <div class="stat-card">
                    <h3>Sudah Selesai</h3>
                    <div class="value">3</div>
                    <div class="change up">+1 minggu ini</div>
                </div>
                <div class="stat-card">
                    <h3>Lama Belajar</h3>
                    <div class="value">24h</div>
                    <div class="change up">+4h minggu ini</div>
                </div>
                <div class="stat-card">
                    <h3>Progress</h3>
                    <div class="value">68%</div>
                    <div class="change up">+12% minggu ini</div>
                </div>
            </div>
            
            <!-- Courses Table -->
            <h2 class="section-title">Daftar Kursus Bahasa</h2>
            <div class="courses-table">
                <table>
                    <thead>
                        <tr>
                            <th>Bahasa</th>
                            <th>Level</th>
                            <th>Progress</th>
                            <th>Durasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="course-name">Bahasa Inggris</td>
                            <td><span class="course-level level intermediate">Menengah</span></td>
                            <td>
                                <div class="progress-bar">
                                    <div class="fill" style="width: 75%"></div>
                                </div>
                            </td>
                            <td>12 jam</td>
                            <td><button class="action-btn">Lanjutkan</button></td>
                        </tr>
                        <tr>
                            <td class="course-name">Bahasa Mandarin</td>
                            <td><span class="course-level level beginner">Pemula</span></td>
                            <td>
                                <div class="progress-bar">
                                    <div class="fill" style="width: 30%"></div>
                                </div>
                            </td>
                            <td>15 jam</td>
                            <td><button class="action-btn">Lanjutkan</button></td>
                        </tr>
                        <tr>
                            <td class="course-name">Bahasa Jepang</td>
                            <td><span class="course-level level beginner">Pemula</span></td>
                            <td>
                                <div class="progress-bar">
                                    <div class="fill" style="width: 45%"></div>
                                </div>
                            </td>
                            <td>18 jam</td>
                            <td><button class="action-btn">Lanjutkan</button></td>
                        </tr>
                        <tr>
                            <td class="course-name">Bahasa Prancis</td>
                            <td><span class="course-level level advanced">Mahir</span></td>
                            <td>
                                <div class="progress-bar">
                                    <div class="fill" style="width: 90%"></div>
                                </div>
                            </td>
                            <td>10 jam</td>
                            <td><button class="action-btn">Lanjutkan</button></td>
                        </tr>
                        <tr>
                            <td class="course-name">Bahasa Spanyol</td>
                            <td><span class="course-level level intermediate">Menengah</span></td>
                            <td>
                                <div class="progress-bar">
                                    <div class="fill" style="width: 60%"></div>
                                </div>
                            </td>
                            <td>14 jam</td>
                            <td><button class="action-btn">Lanjutkan</button></td>
                        </tr>
                        <tr>
                            <td class="course-name">Bahasa Arab</td>
                            <td><span class="course-level level beginner">Pemula</span></td>
                            <td>
                                <div class="progress-bar">
                                    <div class="fill" style="width: 15%"></div>
                                </div>
                            </td>
                            <td>20 jam</td>
                            <td><button class="action-btn">Lanjutkan</button></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>