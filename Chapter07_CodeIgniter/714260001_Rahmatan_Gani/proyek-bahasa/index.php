<?php
session_start();

// Jika sudah login, redirect ke dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar Bahasa - Platform Pembelajaran Bahasa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: #f8f9fa;
            color: #1a1a1a;
            line-height: 1.6;
        }
        
        header {
            background: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            padding: 20px;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 18px;
            font-weight: 600;
            color: #0d7377;
            letter-spacing: -0.5px;
        }
        
        .nav-links a {
            color: #64748b;
            text-decoration: none;
            margin-left: 30px;
            font-size: 14px;
            transition: color 0.2s;
        }
        
        .nav-links a:hover {
            color: #0d7377;
        }
        
        .login-btn {
            padding: 10px 20px;
            background: #0d7377;
            border: none;
            color: #ffffff;
            font-size: 14px;
            cursor: pointer;
            border-radius: 8px;
            transition: all 0.2s;
            font-weight: 500;
        }
        
        .login-btn:hover {
            background: #0a5a63;
            box-shadow: 0 2px 8px rgba(13, 115, 119, 0.15);
        }
        
        .hero {
            max-width: 1200px;
            margin: 0 auto;
            padding: 100px 20px;
            text-align: center;
        }
        
        .hero h1 {
            font-size: 48px;
            font-weight: 600;
            margin-bottom: 20px;
            color: #1a1a1a;
            letter-spacing: -1px;
        }
        
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 32px;
            }
        }
        
        .hero p {
            font-size: 16px;
            color: #64748b;
            margin-bottom: 40px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .cta-button {
            display: inline-block;
            padding: 12px 32px;
            background: #0d7377;
            border: none;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.2s;
        }
        
        .cta-button:hover {
            background: #0a5a63;
            box-shadow: 0 4px 12px rgba(13, 115, 119, 0.2);
        }
        
        .features {
            max-width: 1200px;
            margin: 80px auto 0;
            padding: 60px 20px;
            border-top: 1px solid #e2e8f0;
        }
        
        .features h2 {
            font-size: 28px;
            margin-bottom: 40px;
            color: #1a1a1a;
            font-weight: 600;
        }
        
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
        }
        
        .feature-item {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 24px;
            border-radius: 12px;
            transition: all 0.2s;
        }
        
        .feature-item:hover {
            border-color: #0d7377;
            box-shadow: 0 4px 12px rgba(13, 115, 119, 0.1);
        }
        
        .feature-item h3 {
            color: #0d7377;
            margin-bottom: 12px;
            font-size: 16px;
            font-weight: 600;
        }
        
        .feature-item p {
            color: #64748b;
            font-size: 14px;
            line-height: 1.6;
        }
        
        footer {
            border-top: 1px solid #e2e8f0;
            padding: 40px 20px;
            text-align: center;
            color: #94a3b8;
            margin-top: 80px;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <div class="logo">belajar.bahasa</div>
            <div class="nav-links">
                <a href="simple_login.php">
                    <button class="login-btn">Masuk</button>
                </a>
            </div>
        </div>
    </header>
    
    <section class="hero">
        <h1>Belajar bahasa dengan cara yang efektif</h1>
        <p>Platform pembelajaran bahasa interaktif dengan kurikulum terstruktur dari level pemula hingga mahir. Pelajari bahasa pilihan kamu sekarang.</p>
        <a href="simple_login.php" class="cta-button">Mulai Belajar</a>
    </section>
    
    <section class="features">
        <h2>Bahasa yang Tersedia</h2>
        <div class="feature-grid">
            <div class="feature-item">
                <h3>Bahasa Inggris</h3>
                <p>Kuasai komunikasi global. Dari kosakata dasar hingga percakapan profesional untuk bisnis dan kehidupan sehari-hari.</p>
            </div>
            <div class="feature-item">
                <h3>Bahasa Mandarin</h3>
                <p>Pelajari bahasa dengan populasi penutur terbesar. Fokus pada nada, karakter, dan percakapan praktis.</p>
            </div>
            <div class="feature-item">
                <h3>Bahasa Jepang</h3>
                <p>Kuasai hiragana, katakana, dan kanji. Pahami budaya lewat bahasa dengan metode pembelajaran interaktif.</p>
            </div>
            <div class="feature-item">
                <h3>Bahasa Prancis</h3>
                <p>Belajar bahasa keanggunan dengan tata bahasa terstruktur dan pelafalan yang akurat dari pengajar berpengalaman.</p>
            </div>
            <div class="feature-item">
                <h3>Bahasa Spanyol</h3>
                <p>Kuasai bahasa yang ditutur lebih dari 500 juta orang. Budaya dan linguistik bersatu dalam satu platform.</p>
            </div>
            <div class="feature-item">
                <h3>Bahasa Arab</h3>
                <p>Pahami bahasa dengan sejarah kaya. Dari alfabet hingga percakapan sehari-hari dengan materi berkualitas.</p>
            </div>
        </div>
    </section>
    
    <footer>
        <p>&copy; 2026 belajar.bahasa. Platform pembelajaran bahasa interaktif untuk semua tingkat kemampuan.</p>
    </footer>
</body>
</html>