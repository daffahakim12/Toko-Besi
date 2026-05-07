<?php
// index.php – Landing Page Toko Besi
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IRONCORE • Kuat, Kokoh, Terpercaya</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary: #10b981;
            --dark: #0f172a;
            --text: #334155;
            --muted: #64748b;
            --bg: #f1f5f9;
            --white: #ffffff;
            --border: #e2e8f0;
            --shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            --radius: 18px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
        }

        a {
            text-decoration: none;
        }

        .container {
            width: 100%;
            max-width: none;
            margin: 0;
            padding-left: 32px;
            padding-right: 32px;
        }

        header {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
        }

        .navbar {
            min-height: 74px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            flex-wrap: nowrap;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            flex-shrink: 0;
        }

        .brand-logo-img {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            object-fit: contain;
            display: block;
            flex-shrink: 0;
            background: #ffffff;
            padding: 4px;
            box-shadow: var(--shadow);
        }

        .brand-text {
            min-width: 0;
        }

        .brand-text h1 {
            font-size: 18px;
            line-height: 1.1;
            color: var(--dark);
            margin: 0 0 2px;
            white-space: nowrap;
        }

        .brand-text span {
            font-size: 12px;
            color: var(--muted);
            white-space: nowrap;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: nowrap;
            flex-shrink: 0;
        }

        .nav-links a {
            color: var(--dark);
            font-weight: 500;
            padding: 10px 14px;
            border-radius: 10px;
            transition: 0.2s ease;
            white-space: nowrap;
        }

        .nav-links a:hover {
            background: #eff6ff;
            color: var(--primary);
        }

        .nav-login {
            border: 1px solid var(--border);
            background: white;
        }

        .nav-shop {
            background: var(--primary);
            color: white !important;
        }

        .nav-shop:hover {
            background: var(--primary-dark) !important;
        }

        .hero {
            padding: 72px 0 64px;
            background:
                radial-gradient(circle at top right, rgba(16, 185, 129, 0.25), transparent 32%),
                linear-gradient(135deg, #2563eb 0%, #0ea5e9 50%, #10b981 100%);
            color: white;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 48px;
            align-items: center;
        }

        .hero-badge {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .hero h2 {
            font-size: 56px;
            line-height: 1.1;
            font-weight: 800;
            margin-bottom: 18px;
            max-width: 700px;
        }

        .hero p {
            font-size: 18px;
            color: rgba(255, 255, 255, 0.92);
            max-width: 700px;
            margin-bottom: 26px;
        }

        .hero-actions {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 14px 24px;
            border-radius: 12px;
            font-weight: 700;
            transition: 0.2s ease;
        }

        .btn-primary {
            background: white;
            color: var(--primary);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            background: #f8fafc;
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.08);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.28);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.16);
        }

        .hero-card {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 24px;
            padding: 24px;
            backdrop-filter: blur(12px);
            box-shadow: var(--shadow);
            width: 100%;
        }

        .hero-card h3 {
            font-size: 20px;
            margin-bottom: 16px;
            color: white;
        }

        .hero-stats {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .stat-item {
            padding: 18px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.12);
        }

        .stat-item strong {
            display: block;
            font-size: 20px;
            margin-bottom: 6px;
            color: white;
        }

        .stat-item span {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.9);
        }

        .section {
            padding: 68px 0;
            scroll-margin-top: 90px;
        }

        .section-head {
            text-align: center;
            max-width: 760px;
            margin: 0 auto 40px;
        }

        .section-head h2 {
            font-size: 28px;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .section-head p {
            color: var(--muted);
            font-size: 16px;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 24px;
        }

        .card {
            background: white;
            border-radius: var(--radius);
            padding: 26px;
            border: 1px solid #eaf0f6;
            box-shadow: var(--shadow);
            transition: 0.22s ease;
            width: 100%;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .feature-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #dbeafe, #dcfce7);
            color: var(--primary);
            font-size: 24px;
            margin-bottom: 16px;
        }

        .card h3 {
            color: var(--dark);
            font-size: 19px;
            margin-bottom: 10px;
        }

        .card p {
            color: var(--muted);
            font-size: 15px;
        }

        .products-section {
            background: #ffffff;
        }

        .product-tag {
            display: inline-block;
            margin-bottom: 14px;
            padding: 6px 12px;
            border-radius: 999px;
            background: #eff6ff;
            color: var(--primary);
            font-size: 12px;
            font-weight: 700;
        }

        .product-card a {
            display: inline-block;
            margin-top: 16px;
            font-weight: 700;
            color: var(--primary);
        }

        .product-card a:hover {
            text-decoration: underline;
        }

        .contact-box {
            background: linear-gradient(135deg, #1e293b, #334155);
            color: white;
            border-radius: 24px;
            padding: 46px 28px;
            text-align: center;
            box-shadow: var(--shadow);
            width: 100%;
        }

        .contact-box h2 {
            font-size: 30px;
            margin-bottom: 10px;
        }

        .contact-box p {
            color: rgba(255, 255, 255, 0.88);
            margin-bottom: 8px;
        }

        .contact-box a {
            color: #86efac;
            font-weight: 700;
        }

        footer {
            padding: 26px 0 30px;
            text-align: center;
            color: var(--muted);
            font-size: 14px;
        }

        @media (max-width: 1100px) {
            .container {
                padding-left: 24px;
                padding-right: 24px;
            }

            .navbar {
                gap: 16px;
            }

            .nav-links a {
                padding: 9px 12px;
                font-size: 14px;
            }

            .brand-text h1 {
                font-size: 17px;
            }

            .brand-text span {
                font-size: 11px;
            }
        }

        @media (max-width: 992px) {
            .hero-grid {
                grid-template-columns: 1fr;
                gap: 32px;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }

            .products-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .hero h2 {
                font-size: 42px;
            }

            .navbar {
                flex-direction: column;
                align-items: flex-start;
                padding: 14px 0;
            }

            .nav-links {
                flex-wrap: wrap;
            }
        }

        @media (max-width: 768px) {
            .container {
                padding-left: 18px;
                padding-right: 18px;
            }

            .hero {
                padding: 56px 0 52px;
            }

            .hero h2 {
                font-size: 34px;
            }

            .hero p {
                font-size: 16px;
            }

            .hero-stats {
                grid-template-columns: 1fr;
            }

            .section {
                padding: 56px 0;
            }

            .section-head h2,
            .contact-box h2 {
                font-size: 26px;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .hero-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .brand-logo-img {
                width: 42px;
                height: 42px;
            }

            .brand-text h1,
            .brand-text span {
                white-space: normal;
            }
        }
    </style>
</head>
<body>

<header>
    <div class="container navbar">
        <div class="brand">
            <img src="assets/images/IronCore2.png" alt="Logo IRONCORE" class="brand-logo-img">
            <div class="brand-text">
                <h1>IRONCORE</h1>
                <span>Toko Besi • Kuat & Terpercaya</span>
            </div>
        </div>

        <nav class="nav-links">
            <a href="#produk">Produk</a>
            <a href="#fitur">Keunggulan</a>
            <a href="#kontak">Kontak</a>
            <a href="user/login.php" class="nav-login">Login</a>
            <a href="user/katalog.php" class="nav-shop">Belanja</a>
        </nav>
    </div>
</header>

<section class="hero">
    <div class="container hero-grid">
        <div>
            <span class="hero-badge">Bahan Bangunan Berkualitas</span>
            <h2>Besi Berkualitas untuk Segala Kebutuhan Konstruksi</h2>
            <p>
                Mulai dari pembangunan rumah, ruko, gudang, sampai proyek besar,
                IRONCORE siap menyediakan material besi yang kuat, kokoh, dan terpercaya.
            </p>

            <div class="hero-actions">
                <a class="btn btn-primary" href="user/katalog.php">Lihat Produk</a>
                <a class="btn btn-secondary" href="#fitur">Pelajari Lebih Lanjut</a>
            </div>
        </div>

        <div class="hero-card">
            <h3>Kenapa pelanggan memilih IRONCORE?</h3>
            <div class="hero-stats">
                <div class="stat-item">
                    <strong>100%</strong>
                    <span>Produk terpilih dan berkualitas</span>
                </div>
                <div class="stat-item">
                    <strong>Harga</strong>
                    <span>Bersaing untuk kebutuhan proyek</span>
                </div>
                <div class="stat-item">
                    <strong>Cepat</strong>
                    <span>Respon order dan pengiriman</span>
                </div>
                <div class="stat-item">
                    <strong>Siap</strong>
                    <span>Untuk kebutuhan rumah hingga industri</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="fitur" class="section">
    <div class="container">
        <div class="section-head">
            <h2>Kenapa Pilih IRONCORE?</h2>
            <p>
                Kami membantu kebutuhan material bangunan dengan produk berkualitas,
                harga bersahabat, dan pelayanan cepat.
            </p>
        </div>

        <div class="features-grid">
            <div class="card">
                <div class="feature-icon">✔</div>
                <h3>Kualitas Terjamin</h3>
                <p>Besi kuat, tahan lama, dan cocok digunakan untuk berbagai kebutuhan konstruksi.</p>
            </div>

            <div class="card">
                <div class="feature-icon">💰</div>
                <h3>Harga Bersaing</h3>
                <p>Harga tetap kompetitif sehingga proyek berjalan lancar tanpa membebani anggaran.</p>
            </div>

            <div class="card">
                <div class="feature-icon">🚚</div>
                <h3>Pengiriman Cepat</h3>
                <p>Pesanan diproses dengan cepat agar material segera sampai ke lokasi proyek Anda.</p>
            </div>
        </div>
    </div>
</section>

<section id="produk" class="section products-section">
    <div class="container">
        <div class="section-head">
            <h2>Produk Terlaris</h2>
            <p>Beberapa produk unggulan yang paling banyak dicari pelanggan kami.</p>
        </div>

        <div class="products-grid">
            <div class="card product-card">
                <span class="product-tag">Best Seller</span>
                <h3>Besi Beton</h3>
                <p>Kuat untuk pondasi rumah, bangunan bertingkat, dan kebutuhan struktur utama.</p>
                <a href="user/katalog.php">Lihat Detail</a>
            </div>

            <div class="card product-card">
                <span class="product-tag">Favorit</span>
                <h3>Besi Hollow</h3>
                <p>Cocok untuk pagar, plafon, kanopi, dan berbagai rangka bangunan modern.</p>
                <a href="user/katalog.php">Lihat Detail</a>
            </div>

            <div class="card product-card">
                <span class="product-tag">Serbaguna</span>
                <h3>Besi Siku</h3>
                <p>Pilihan tepat untuk rak, konstruksi ringan, dan kebutuhan fabrikasi lainnya.</p>
                <a href="user/katalog.php">Lihat Detail</a>
            </div>

            <div class="card product-card">
                <span class="product-tag">Kokoh</span>
                <h3>Plat Besi</h3>
                <p>Material andal dengan daya tahan tinggi untuk berbagai kebutuhan industri.</p>
                <a href="user/katalog.php">Lihat Detail</a>
            </div>
        </div>
    </div>
</section>

<section id="kontak" class="section">
    <div class="container">
        <div class="contact-box">
            <h2>Hubungi Kami</h2>
            <p>Butuh konsultasi atau ingin langsung order? Tim kami siap membantu.</p>
            <p><strong>WhatsApp:</strong> <a href="https://wa.me/6281234567890">0812-3456-7890</a></p>
            <p><strong>Alamat:</strong> Jl. Pembangunan No. 88, Jakarta</p>
        </div>
    </div>
</section>

<footer>
    <div class="container">
        <p>© <?= date('Y'); ?> IRONCORE • Semua Hak Dilindungi</p>
    </div>
</footer>

</body>
</html>