<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIJASU - Sistem Informasi Jasa Suruh</title>
    <link href="https://fonts.googleapis.com/css2?family=Space+Mono:wght@400;700&family=Syne:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="noise"></div>

<nav class="navbar">
    <div class="nav-brand">
        <span class="brand-dot"></span>
        SIJASU
    </div>
    <div class="nav-links">
        <a href="pelanggan.php" class="nav-link">Pelanggan</a>
        <a href="layanan.php" class="nav-link">Layanan</a>
        <a href="pesanan.php" class="nav-link">Pesanan</a>
    </div>
</nav>

<main class="hero">
    <div class="hero-tag">v1.0 — Sistem Aktif</div>
    <h1 class="hero-title">
        <span class="title-outline">SI</span>JASU
    </h1>
    <p class="hero-sub">Sistem Informasi Jasa Suruh</p>
    <p class="hero-desc">Kelola pelanggan, layanan, dan transaksi pesanan dalam satu platform yang efisien dan modern.</p>

    <div class="menu-grid">
        <a href="pelanggan.php" class="menu-card card-1">
            <div class="card-num">01</div>
            <div class="card-icon">👥</div>
            <div class="card-body">
                <h3>Master Pelanggan</h3>
                <p>Kelola data pelanggan setia kamu</p>
            </div>
            <div class="card-arrow">→</div>
        </a>

        <a href="layanan.php" class="menu-card card-2">
            <div class="card-num">02</div>
            <div class="card-icon">⚡</div>
            <div class="card-body">
                <h3>Master Layanan Jasa</h3>
                <p>Atur jenis layanan & harga jasa</p>
            </div>
            <div class="card-arrow">→</div>
        </a>

        <a href="pesanan.php" class="menu-card card-3">
            <div class="card-num">03</div>
            <div class="card-icon">📦</div>
            <div class="card-body">
                <h3>Transaksi Pesanan</h3>
                <p>Catat & pantau semua pesanan masuk</p>
            </div>
            <div class="card-arrow">→</div>
        </a>
    </div>

    <div class="footer-bar">
        <span>© 2026 SIJASU</span>
        <span class="sep">—</span>
        <span>Sistem Informasi Jasa Suruh</span>
        <span class="sep">—</span>
        <span>Bandar Lampung</span>
    </div>
</main>

</body>
</html>
