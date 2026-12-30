<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#fff8f1">
    <title>{{ config('app.name', 'Kantinku') }} — Pesan Makan Tanpa Antre</title>
</head>
<body>
<header class="site-header">
    <a class="brand" href="{{ url('/') }}"><span class="brand-mark">K</span><span>Kantinku<span style="color:var(--orange)">.</span></span></a>
    <nav class="nav-links" aria-label="Navigasi utama">
        <a href="#keunggulan">Keunggulan</a>
        @if (Route::has('login'))
            <a href="{{ route('login') }}">Masuk</a>
        @endif
        @if (Route::has('register'))
            <a class="nav-action" href="{{ route('register') }}">Daftar gratis</a>
        @endif
    </nav>
</header>
<main>
    <section class="hero-wrap">
        <div class="hero">
            <div class="hero-content">
                <span class="eyebrow">⚡ Pesan praktis, langsung dari HP</span>
                <h1>Lapar? Pesan di <span>Kantinku</span> aja!</h1>
                <p class="hero-copy">Makanan hangat, minuman segar, dan snack favoritmu dari kantin. Pilih menu, pesan, lalu pantau status pesanan sampai siap diambil.</p>
                <div class="hero-actions">
                    <a class="btn btn-primary" href="#keunggulan">Jelajahi Kantinku <span aria-hidden="true">→</span></a>
                    @if (Route::has('register'))
                        <a class="btn btn-light" href="{{ route('register') }}">Daftar gratis</a>
                    @elseif (Route::has('login'))
                        <a class="btn btn-light" href="{{ route('login') }}">Masuk akun</a>
                    @endif
                </div>
            </div>
            <div class="hero-visual">
                <img class="food-photo" src="{{ asset('images/hero-kantinku.png') }}" alt="Hidangan nasi goreng, sate, sambal, dan es teh">
                <div class="floating-note">
                    <span class="note-icon">🍽️</span>
                    <div><div class="note-title">Menu favoritmu menanti</div><div class="note-sub">Praktis • Cepat • Tanpa antre</div></div>
                </div>
            </div>
        </div>
    </section>
    <section class="trust-row" aria-label="Keunggulan Kantinku">
        <div class="trust-item"><div class="trust-number">Praktis</div><div class="trust-label">Pesan dari mana saja</div></div>
        <div class="trust-item"><div class="trust-number">Cepat</div><div class="trust-label">Pantau status pesanan</div></div>
        <div class="trust-item"><div class="trust-number">Mudah</div><div class="trust-label">Ambil saat sudah siap</div></div>
    </section>
    <section class="benefits" id="keunggulan">
        <div class="section-heading"><h2>Jajan jadi lebih gampang</h2><p>Semua kebutuhan kantin dalam satu tempat.</p></div>
        <div class="benefit-grid">
            <article class="benefit"><div class="benefit-icon">📱</div><h3>Pesan lewat HP</h3><p>Pilih makanan dan minuman favorit tanpa harus mengantre di depan kantin.</p></article>
            <article class="benefit"><div class="benefit-icon">🧾</div><h3>Pesanan lebih teratur</h3><p>Lihat informasi pesanan dengan lebih jelas dan praktis.</p></article>
            <article class="benefit"><div class="benefit-icon">⏱️</div><h3>Pantau status pesanan</h3><p>Ketahui perkembangan pesanan hingga waktunya diambil.</p></article>
        </div>
    </section>
</main>
<footer>© {{ date('Y') }} Kantinku. Teman jajan praktis di lingkungan kampus.</footer>
</body>
</html>
