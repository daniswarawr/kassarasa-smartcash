<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KassaRasa • SmartCash UMKM — Kasir Digital & Manajemen Kuliner</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-kassarasa.jpg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --emerald-dark: #09352d;
            --emerald: #0E4D42;
            --emerald-light: #146354;
            --lime: #A3C639;
            --lime-dark: #84a624;
            --bg-cream: #F7F9F7;
            --text-dark: #0F172A;
            --text-muted: #475569;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--text-dark);
            background: var(--bg-cream);
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* Animations */
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        @keyframes floatParticle {
            0% { transform: translateY(0) scale(1); opacity: 0.25; }
            50% { transform: translateY(-22px) scale(1.25); opacity: 0.7; }
            100% { transform: translateY(0) scale(1); opacity: 0.25; }
        }
        @keyframes pulseGlow {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.45; transform: scale(1.4); }
        }
        @keyframes receiptSlide {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }
        @keyframes barGrow1 {
            0%, 100% { transform: scaleY(0.65); }
            50% { transform: scaleY(1); }
        }
        @keyframes barGrow2 {
            0%, 100% { transform: scaleY(1); }
            50% { transform: scaleY(0.6); }
        }
        @keyframes arrowFlow {
            0%, 100% { opacity: 0.35; transform: translateX(-3px); }
            50% { opacity: 1; transform: translateX(4px); }
        }
        .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Navbar */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(14, 77, 66, 0.1);
        }
        .container {
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 20px;
        }
        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 70px;
            gap: 16px;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .brand img {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid rgba(14, 77, 66, 0.18);
        }
        .brand-text { display: flex; flex-direction: column; line-height: 1.1; }
        .brand-title { font-size: 16px; font-weight: 800; color: var(--emerald); letter-spacing: 0.04em; }
        .brand-sub { font-size: 10px; font-weight: 700; color: var(--lime-dark); letter-spacing: 0.1em; }
        .nav-links {
            display: none;
            gap: 28px;
            align-items: center;
        }
        @media (min-width: 768px) {
            .nav-links { display: flex; }
        }
        .nav-links a {
            text-decoration: none;
            color: var(--text-muted);
            font-size: 14px;
            font-weight: 600;
            transition: color 0.2s;
        }
        .nav-links a:hover { color: var(--emerald); }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 22px;
            border-radius: 9999px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: transform 0.2s, box-shadow 0.2s, background 0.2s;
        }
        .btn:hover { transform: translateY(-2px); }
        .btn-primary {
            background: var(--emerald);
            color: #fff;
            box-shadow: 0 8px 18px -6px rgba(14, 77, 66, 0.5);
        }
        .btn-lime {
            background: var(--lime);
            color: var(--emerald-dark);
            box-shadow: 0 8px 20px -6px rgba(163, 198, 57, 0.65);
        }
        .btn-glass {
            background: rgba(255, 255, 255, 0.13);
            color: #fff;
            border: 1px solid rgba(255, 255, 255, 0.28);
        }

        /* Hero */
        .hero {
            position: relative;
            background: linear-gradient(135deg, #072923 0%, #0E4D42 52%, #156858 100%);
            color: #fff;
            padding: 72px 0 84px;
            overflow: hidden;
        }
        .hero-particles span {
            position: absolute;
            border-radius: 9999px;
            pointer-events: none;
        }
        .hero-grid {
            position: relative;
            z-index: 2;
            display: grid;
            grid-template-columns: 1fr;
            gap: 42px;
            align-items: center;
        }
        @media (min-width: 960px) {
            .hero-grid { grid-template-columns: 1.05fr 1fr; }
        }
        .badge-live {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.05em;
        }
        .badge-dot {
            width: 8px;
            height: 8px;
            border-radius: 9999px;
            background: var(--lime);
            animation: pulseGlow 1.8s infinite;
        }
        .hero h1 {
            margin-top: 18px;
            font-size: clamp(30px, 4.4vw, 48px);
            font-weight: 800;
            line-height: 1.15;
            letter-spacing: -0.02em;
        }
        .hero h1 span { color: var(--lime); }
        .hero p.lead {
            margin-top: 16px;
            font-size: 16px;
            color: rgba(255, 255, 255, 0.86);
            max-width: 530px;
        }
        .hero-cta {
            margin-top: 28px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }
        .hero-stats {
            margin-top: 34px;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            padding-top: 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
        }
        .hero-stat-num { font-size: 24px; font-weight: 800; color: var(--lime); }
        .hero-stat-label { font-size: 12px; color: rgba(255, 255, 255, 0.8); }

        /* Animated Workflow Card */
        .workflow-box {
            background: rgba(255, 255, 255, 0.09);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(14px);
            border-radius: 22px;
            padding: 22px;
            box-shadow: 0 24px 48px -12px rgba(0, 0, 0, 0.35);
            animation: floatSlow 5.5s ease-in-out infinite;
        }
        .workflow-cards {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
            margin-top: 14px;
        }
        @media (min-width: 540px) {
            .workflow-cards { grid-template-columns: repeat(3, 1fr); }
        }
        .wf-card {
            position: relative;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 16px;
            padding: 14px 10px;
            text-align: center;
        }
        .wf-card h4 { font-size: 13px; font-weight: 800; color: var(--lime); margin-top: 6px; }
        .wf-card p { font-size: 11.5px; color: rgba(255, 255, 255, 0.85); margin-top: 4px; line-height: 1.35; }

        /* Sections */
        section.section { padding: 76px 0; }
        .section-head { text-align: center; max-width: 650px; margin: 0 auto 46px; }
        .section-tag {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 9999px;
            background: rgba(14, 77, 66, 0.1);
            color: var(--emerald);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .section-head h2 {
            margin-top: 12px;
            font-size: clamp(24px, 3vw, 34px);
            font-weight: 800;
            color: var(--text-dark);
        }
        .section-head p { margin-top: 10px; color: var(--text-muted); font-size: 15px; }

        .grid-4 { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; }
        .grid-3 { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 22px; }

        .feature-card {
            background: #fff;
            border-radius: 18px;
            padding: 26px;
            border: 1px solid rgba(14, 77, 66, 0.09);
            box-shadow: 0 8px 24px -10px rgba(15, 23, 42, 0.08);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 18px 34px -12px rgba(14, 77, 66, 0.18);
        }
        .feature-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: rgba(14, 77, 66, 0.09);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 16px;
        }
        .feature-card h3 { font-size: 17px; font-weight: 800; color: var(--emerald); }
        .feature-card p { margin-top: 8px; font-size: 13.5px; color: var(--text-muted); }

        /* Menu Showcase */
        .menu-card {
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid rgba(14, 77, 66, 0.08);
            box-shadow: 0 8px 20px -10px rgba(0, 0, 0, 0.08);
            transition: transform 0.25s ease;
        }
        .menu-card:hover { transform: translateY(-5px); }
        .menu-card img { width: 100%; height: 190px; object-fit: cover; display: block; }
        .menu-body { padding: 16px; }
        .menu-cat {
            display: inline-block;
            font-size: 11px;
            font-weight: 700;
            color: var(--emerald);
            background: rgba(163, 198, 57, 0.25);
            padding: 3px 10px;
            border-radius: 9999px;
        }
        .menu-title { margin-top: 8px; font-size: 16px; font-weight: 800; }
        .menu-price { margin-top: 6px; font-size: 15px; font-weight: 800; color: var(--emerald); }

        /* Interactive HPP Simulator */
        .sim-box {
            background: linear-gradient(135deg, #09352d 0%, #0E4D42 100%);
            color: #fff;
            border-radius: 24px;
            padding: 34px;
            display: grid;
            grid-template-columns: 1fr;
            gap: 28px;
            align-items: center;
        }
        @media (min-width: 860px) {
            .sim-box { grid-template-columns: 1.1fr 0.9fr; }
        }
        .sim-input-group { margin-top: 14px; }
        .sim-input-group label { display: block; font-size: 12.5px; color: rgba(255,255,255,0.8); margin-bottom: 5px; }
        .sim-input-group input {
            width: 100%;
            padding: 10px 14px;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,0.22);
            background: rgba(255,255,255,0.12);
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            outline: none;
        }
        .sim-result {
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.18);
            border-radius: 18px;
            padding: 22px;
        }
        .sim-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            font-size: 14px;
            border-bottom: 1px dashed rgba(255,255,255,0.18);
        }
        .sim-row:last-child { border-bottom: none; font-size: 17px; font-weight: 800; color: var(--lime); padding-top: 12px; }

        /* Role Cards */
        .role-access {
            background: #fff;
            border-radius: 18px;
            padding: 24px;
            border: 1px solid rgba(14, 77, 66, 0.1);
        }
        .role-cred {
            margin-top: 14px;
            background: #F1F5F9;
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 12.5px;
            font-family: monospace;
            color: var(--emerald-dark);
        }

        footer {
            background: #072923;
            color: rgba(255, 255, 255, 0.78);
            padding: 36px 0;
            text-align: center;
            font-size: 13.5px;
        }
    </style>
</head>
<body>
    {{-- Navbar --}}
    <header class="navbar">
        <div class="container nav-inner">
            <a href="/" class="brand">
                <img src="{{ asset('images/logo-kassarasa.jpg') }}" alt="Logo KassaRasa">
                <div class="brand-text">
                    <span class="brand-title">KASSARASA</span>
                    <span class="brand-sub">SMARTCASH UMKM</span>
                </div>
            </a>

            <nav class="nav-links">
                <a href="#fitur">Fitur Unggulan</a>
                <a href="#peran">Alur Peran</a>
                <a href="#menu">Menu Populer</a>
                <a href="#simulasi">Simulasi HPP</a>
            </nav>

            <a href="{{ url('/admin') }}" class="btn btn-primary">
                Masuk Dashboard →
            </a>
        </div>
    </header>

    {{-- Hero Section --}}
    <section class="hero">
        <div class="hero-particles">
            <span style="top:14%;left:6%;width:12px;height:12px;background:#A3C639;animation:floatParticle 5s infinite;"></span>
            <span style="top:72%;left:14%;width:8px;height:8px;background:#fff;animation:floatParticle 4.2s infinite 1s;"></span>
            <span style="top:22%;right:10%;width:14px;height:14px;background:#A3C639;animation:floatParticle 6s infinite 0.5s;"></span>
            <span style="bottom:16%;right:26%;width:9px;height:9px;background:#fff;animation:floatParticle 4.8s infinite 1.4s;"></span>
            <div style="position:absolute;right:-90px;top:-90px;width:360px;height:360px;border-radius:999px;background:radial-gradient(circle, rgba(163,198,57,0.22) 0%, transparent 70%);pointer-events:none;"></div>
        </div>

        <div class="container hero-grid">
            <div>
                <div class="badge-live">
                    <span class="badge-dot"></span>
                    PLATFORM KASIR DIGITAL &amp; MANAJEMEN UMKM KULINER
                </div>

                <h1>Satu Platform untuk <span>Kasir, Stok Bahan &amp; HPP</span> UMKM Kuliner</h1>
                <p class="lead">
                    <strong>KassaRasa • SmartCash</strong> membantu warung, kedai minuman, dan kafe mencatat transaksi lebih cepat, memotong stok bahan baku otomatis via resep, menghitung HPP, hingga memantau laba bersih.
                </p>

                <div class="hero-cta">
                    <a href="{{ url('/admin') }}" class="btn btn-lime">
                        🚀 Buka Aplikasi Sekarang
                    </a>
                    <a href="#fitur" class="btn btn-glass">
                        Pelajari Fitur Unggulan
                    </a>
                </div>

                <div class="hero-stats">
                    <div>
                        <div class="hero-stat-num">{{ number_format($productCount) }}+</div>
                        <div class="hero-stat-label">Menu Kuliner Aktif</div>
                    </div>
                    <div>
                        <div class="hero-stat-num">{{ number_format($transactionCount) }}+</div>
                        <div class="hero-stat-label">Transaksi Tercatat</div>
                    </div>
                    <div>
                        <div class="hero-stat-num">{{ number_format($ingredientCount) }}</div>
                        <div class="hero-stat-label">Bahan Baku Terpantau</div>
                    </div>
                </div>
            </div>

            {{-- Animated 3-Role Workflow Preview --}}
            <div class="workflow-box">
                <div style="display:flex;justify-content:space-between;align-items:center;font-size:12px;font-weight:700;color:rgba(255,255,255,0.85);">
                    <span>⚡ Alur Operasional Real-Time</span>
                    <span style="color:#A3C639;">Kasir → Admin → Pemilik</span>
                </div>

                <div class="workflow-cards">
                    <div class="wf-card">
                        <svg width="72" height="64" viewBox="0 0 84 72" fill="none" style="margin:0 auto;display:block;">
                            <circle cx="28" cy="20" r="10" fill="#FDE68A"/>
                            <path d="M13 50C13 40.6 19.7 34 28 34C36.3 34 43 40.6 43 50V56H13V50Z" fill="#A3C639"/>
                            <rect x="44" y="26" width="28" height="22" rx="4" fill="#fff"/>
                            <rect x="48" y="30" width="20" height="10" rx="2" fill="#0E4D42"/>
                            <g style="animation:receiptSlide 2.2s ease-in-out infinite;">
                                <rect x="52" y="13" width="12" height="14" rx="2" fill="#fff"/>
                                <line x1="55" y1="18" x2="61" y2="18" stroke="#0E4D42" stroke-width="1.8"/>
                            </g>
                            <rect x="6" y="56" width="72" height="5" rx="2.5" fill="#fff" fill-opacity="0.3"/>
                        </svg>
                        <h4>1. Kasir (POS)</h4>
                        <p>Input pesanan &amp; cetak struk 80mm / WhatsApp</p>
                    </div>

                    <div class="wf-card">
                        <svg width="72" height="64" viewBox="0 0 84 72" fill="none" style="margin:0 auto;display:block;">
                            <circle cx="30" cy="21" r="10" fill="#FDE68A"/>
                            <path d="M15 50C15 40.6 21.7 34 30 34C38.3 34 45 40.6 45 50V56H15V50Z" fill="#34D399"/>
                            <rect x="48" y="30" width="24" height="24" rx="4" fill="#FEF3C7"/>
                            <path d="M54 42L58 46L66 37" stroke="#0E4D42" stroke-width="2.5" stroke-linecap="round"/>
                            <circle cx="67" cy="21" r="6" fill="#A3C639" style="animation:pulseGlow 2s infinite;"/>
                            <rect x="6" y="56" width="72" height="5" rx="2.5" fill="#fff" fill-opacity="0.3"/>
                        </svg>
                        <h4>2. Admin &amp; Dapur</h4>
                        <p>Kelola menu, resep HPP &amp; potong stok bahan</p>
                    </div>

                    <div class="wf-card">
                        <svg width="72" height="64" viewBox="0 0 84 72" fill="none" style="margin:0 auto;display:block;">
                            <circle cx="28" cy="20" r="10" fill="#FDE68A"/>
                            <path d="M13 50C13 40.6 19.7 34 28 34C36.3 34 43 40.6 43 50V56H13V50Z" fill="#fff"/>
                            <rect x="44" y="24" width="32" height="24" rx="4" fill="#09352d" stroke="#A3C639" stroke-width="2"/>
                            <rect x="49" y="36" width="5" height="9" rx="1" fill="#A3C639" style="transform-origin:bottom;animation:barGrow1 2s infinite;"/>
                            <rect x="57" y="31" width="5" height="14" rx="1" fill="#34D399" style="transform-origin:bottom;animation:barGrow2 2s infinite;"/>
                            <rect x="65" y="28" width="5" height="17" rx="1" fill="#A3C639" style="transform-origin:bottom;animation:barGrow1 2s infinite 0.5s;"/>
                            <rect x="6" y="56" width="72" height="5" rx="2.5" fill="#fff" fill-opacity="0.3"/>
                        </svg>
                        <h4>3. Pemilik Usaha</h4>
                        <p>Pantau laba bersih &amp; Business Assistant</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Fitur Unggulan --}}
    <section id="fitur" class="section">
        <div class="container">
            <div class="section-head reveal">
                <span class="section-tag">Solusi Terintegrasi</span>
                <h2>Empat Pilar Keunggulan KassaRasa</h2>
                <p>Dirancang khusus menjawab tantangan nyata UMKM kuliner: transaksi, bahan baku, HPP, dan analisis keuntungan.</p>
            </div>

            <div class="grid-4">
                <div class="feature-card reveal">
                    <div class="feature-icon">🧾</div>
                    <h3>Smart POS &amp; Struk</h3>
                    <p>Kasir cepat dengan foto menu, antrean dapur <em>real-time</em>, shift kasir, cetak struk thermal 80mm, dan kirim struk WhatsApp.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon">📦</div>
                    <h3>Smart Inventory</h3>
                    <p>Setiap menu terhubung ke resep bahan baku. Saat terjual, stok bahan otomatis terpotong dan memberi peringatan stok menipis.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon">🧮</div>
                    <h3>HPP Calculator</h3>
                    <p>Hitung modal per porsi secara akurat dari komposisi bahan dan kemasan, lengkap dengan margin dan simulasi target penjualan.</p>
                </div>
                <div class="feature-card reveal">
                    <div class="feature-icon">✨</div>
                    <h3>Business Assistant</h3>
                    <p>Laporan laba bersih otomatis (setelah biaya operasional), ekspor CSV/Excel, analisis jam ramai, dan prediksi bahan habis.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Menu Populer dari Database --}}
    <section id="menu" class="section" style="background:#fff;">
        <div class="container">
            <div class="section-head reveal">
                <span class="section-tag">Katalog Kuliner</span>
                <h2>Menu Tersedia di Sistem</h2>
                <p>Data menu langsung diambil dari database MySQL beserta foto asli dan harga jualnya.</p>
            </div>

            <div class="grid-4">
                @foreach($featuredProducts as $product)
                    <div class="menu-card reveal">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                        <div class="menu-body">
                            <span class="menu-cat">{{ $product->category->name ?? 'Menu' }}</span>
                            <div class="menu-title">{{ $product->name }}</div>
                            <div class="menu-price">Rp {{ number_format((float)$product->price, 0, ',', '.') }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Simulasi HPP Interaktif --}}
    <section id="simulasi" class="section">
        <div class="container">
            <div class="sim-box reveal">
                <div>
                    <span class="badge-live" style="margin-bottom:12px;">SIMULASI HPP INTERAKTIF</span>
                    <h2 style="font-size:28px;font-weight:800;line-height:1.25;">Coba Hitung Keuntungan Menu Anda</h2>
                    <p style="margin-top:8px;font-size:14px;color:rgba(255,255,255,0.82);">
                        Masukkan estimasi HPP per porsi, harga jual, dan target porsi harian untuk melihat proyeksi laba kotor.
                    </p>

                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:12px;margin-top:14px;">
                        <div class="sim-input-group">
                            <label>HPP / Porsi (Rp)</label>
                            <input type="number" id="simHpp" value="9000" min="0" step="500">
                        </div>
                        <div class="sim-input-group">
                            <label>Harga Jual (Rp)</label>
                            <input type="number" id="simPrice" value="15000" min="0" step="500">
                        </div>
                        <div class="sim-input-group">
                            <label>Target Porsi</label>
                            <input type="number" id="simQty" value="20" min="1">
                        </div>
                    </div>
                </div>

                <div class="sim-result">
                    <div class="sim-row">
                        <span>Laba Kotor / Porsi</span>
                        <strong id="resUnitProfit">Rp 6.000</strong>
                    </div>
                    <div class="sim-row">
                        <span>Margin Keuntungan</span>
                        <strong id="resMargin">40%</strong>
                    </div>
                    <div class="sim-row">
                        <span>Total Omzet</span>
                        <strong id="resRevenue">Rp 300.000</strong>
                    </div>
                    <div class="sim-row">
                        <span>Total HPP</span>
                        <strong id="resTotalHpp">Rp 180.000</strong>
                    </div>
                    <div class="sim-row">
                        <span>Proyeksi Laba Kotor</span>
                        <strong id="resTotalProfit">Rp 120.000</strong>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Pembagian 3 Peran --}}
    <section id="peran" class="section" style="background:#fff;">
        <div class="container">
            <div class="section-head reveal">
                <span class="section-tag">Multi-Role Access</span>
                <h2>Akses Sesuai Peran Tim UMKM</h2>
                <p>Gunakan salah satu akun demo berikut untuk mencoba pengalaman masing-masing peran di dashboard.</p>
            </div>

            <div class="grid-3">
                <div class="role-access reveal">
                    <h3 style="color:var(--emerald);font-size:18px;font-weight:800;">👨‍🍳 1. Kasir</h3>
                    <p style="font-size:13.5px;color:var(--text-muted);margin-top:6px;">Fokus transaksi harian: Kasir Smart POS, cetak struk, antrean dapur, dan buka/tutup shift kasir.</p>
                    <div class="role-cred">
                        Email: <strong>kasir@kasirdigital.com</strong><br>
                        Password: <strong>kasir123</strong>
                    </div>
                </div>

                <div class="role-access reveal">
                    <h3 style="color:var(--emerald);font-size:18px;font-weight:800;">🗂️ 2. Admin</h3>
                    <p style="font-size:13.5px;color:var(--text-muted);margin-top:6px;">Kelola katalog menu, kategori, stok bahan baku (Smart Inventory), resep, dan HPP Calculator.</p>
                    <div class="role-cred">
                        Email: <strong>admin@kasirdigital.com</strong><br>
                        Password: <strong>admin123</strong>
                    </div>
                </div>

                <div class="role-access reveal">
                    <h3 style="color:var(--emerald);font-size:18px;font-weight:800;">💼 3. Pemilik Usaha</h3>
                    <p style="font-size:13.5px;color:var(--text-muted);margin-top:6px;">Akses penuh termasuk biaya operasional, laporan laba bersih, ekspor CSV, Business Assistant &amp; kelola akun.</p>
                    <div class="role-cred">
                        Email: <strong>pemilik@kassarasa.com</strong><br>
                        Password: <strong>pemilik123</strong>
                    </div>
                </div>
            </div>

            <div style="text-align:center;margin-top:38px;">
                <a href="{{ url('/admin') }}" class="btn btn-primary" style="padding:14px 32px;font-size:15px;">
                    Masuk ke Dashboard KassaRasa →
                </a>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <strong>KASSARASA • SMARTCASH UMKM</strong> — Kelompok 3<br>
            Website Kasir Digital &amp; Manajemen Usaha UMKM Kuliner Berbasis Laravel 12 &amp; Filament
        </div>
    </footer>

    <script>
        // Scroll reveal animation
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.12 });

        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

        // Interactive HPP Simulator
        const hppEl = document.getElementById('simHpp');
        const priceEl = document.getElementById('simPrice');
        const qtyEl = document.getElementById('simQty');
        const fmt = (n) => 'Rp ' + Math.round(n).toLocaleString('id-ID');

        function updateSim() {
            const hpp = Math.max(0, Number(hppEl.value) || 0);
            const price = Math.max(0, Number(priceEl.value) || 0);
            const qty = Math.max(1, Number(qtyEl.value) || 1);
            const unitProfit = price - hpp;
            const margin = price > 0 ? ((unitProfit / price) * 100).toFixed(1) : 0;

            document.getElementById('resUnitProfit').textContent = fmt(unitProfit);
            document.getElementById('resMargin').textContent = margin + '%';
            document.getElementById('resRevenue').textContent = fmt(price * qty);
            document.getElementById('resTotalHpp').textContent = fmt(hpp * qty);
            document.getElementById('resTotalProfit').textContent = fmt(unitProfit * qty);
        }

        [hppEl, priceEl, qtyEl].forEach(el => el.addEventListener('input', updateSim));
        updateSim();
    </script>
</body>
</html>
