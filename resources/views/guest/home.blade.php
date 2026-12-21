@extends('layouts.guest.app')

@section('title', 'Home')

@section('content')
  <!-- ===== Hero ===== -->
  <section class="hero-section">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <span class="hero-badge"><i class="bi bi-lightning-charge-fill"></i> Pesan tanpa antre, langsung dari HP</span>
          <h1 class="hero-title">Lapar? Pesan di <span class="hl">Kantinku</span> aja!</h1>
          <p class="hero-desc">
            Makanan hangat, minuman segar, dan snack favoritmu dari kantin kampus. Pilih menu, pesan, lalu pantau statusnya sampai siap diambil.
          </p>
          <div class="d-flex flex-wrap gap-3">
            <a href="#menu" class="btn btn-pill-primary px-4 py-3">
              Lihat Menu <i class="bi bi-arrow-down ms-1"></i>
            </a>
            @guest
              <a href="{{ url('/register') }}" class="btn btn-pill-outline px-4 py-3">Daftar Gratis</a>
            @else
              <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('customer.home') }}" class="btn btn-pill-outline px-4 py-3">
                {{ auth()->user()->isAdmin() ? 'Dashboard Admin' : 'Beranda Saya' }}
              </a>
            @endguest
          </div>
        </div>

        <div class="col-lg-6">
          <div class="hero-plate">
            <div class="plate">🍛</div>
            <div class="hero-chip c1"><span class="em">🥤</span><div>Es Teh Manis<small>Rp 5.000</small></div></div>
            <div class="hero-chip c2"><span class="em">⭐</span><div>Rating {{ $stat['rating'] ?: '4.8' }}<small>dari ulasan pelanggan</small></div></div>
            <div class="hero-chip c3"><span class="em">⚡</span><div>Cepat &amp; Praktis<small>pantau status pesanan</small></div></div>
          </div>
        </div>
      </div>

      <!-- Statistik (data asli dari database) -->
      <div class="stats-container">
        <div class="row text-center g-4">
          <div class="col-md-4 border-end-md">
            <div class="stat-item-number">{{ $stat['menu'] }}+</div>
            <p class="stat-item-label">Menu makanan, minuman &amp; snack</p>
          </div>
          <div class="col-md-4 border-end-md">
            <div class="stat-item-number">{{ $stat['order'] }}</div>
            <p class="stat-item-label">Pesanan telah dibuat pelanggan</p>
          </div>
          <div class="col-md-4">
            <div class="stat-item-number">{{ $stat['rating'] ?: '-' }} <small class="fs-6">/ 5</small></div>
            <p class="stat-item-label">Rata-rata rating dari pelanggan</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== Menu (komponen x-product-card) ===== -->
  @include('guest.partials._product-list', ['dataProduct' => $dataProduct, 'dataCategory' => $dataCategory])

  <!-- ===== Kenapa Kantinku ===== -->
  <section class="features-section" id="fitur">
    <div class="container">
      <div class="text-center section-header">
        <span class="section-eyebrow">Kenapa Kantinku</span>
        <h2 class="section-title">Makan jadi lebih mudah</h2>
        <p class="section-subtitle">Tiga alasan kenapa mahasiswa dan staf kampus suka memesan lewat Kantinku.</p>
      </div>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="feature-card">
            <div class="feature-icon-box icon-orange"><i class="bi bi-lightning-charge"></i></div>
            <h3 class="feature-card-title">Pesan Tanpa Antre</h3>
            <p class="feature-card-desc">Pilih menu dari HP, pesanan langsung masuk ke dapur. Waktu istirahatmu tidak habis di antrean.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-card">
            <div class="feature-icon-box icon-green"><i class="bi bi-wallet2"></i></div>
            <h3 class="feature-card-title">Harga Ramah Kantong</h3>
            <p class="feature-card-desc">Mulai dari Rp 5.000 saja. Harga dan stok selalu sama seperti yang tertera di menu.</p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="feature-card">
            <div class="feature-icon-box icon-blue"><i class="bi bi-bell"></i></div>
            <h3 class="feature-card-title">Status Pesanan Real-time</h3>
            <p class="feature-card-desc">Pending, Diproses, Selesai: pantau perkembangan pesananmu dan dapatkan notifikasi lewat email.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== Cara memesan ===== -->
  <section class="py-5">
    <div class="container">
      <div class="text-center section-header">
        <span class="section-eyebrow">Cara Memesan</span>
        <h2 class="section-title">3 langkah, makanan siap</h2>
      </div>
      <div class="row g-4">
        <div class="col-md-4"><div class="feature-card"><div class="step-num">1</div><h3 class="feature-card-title">Daftar &amp; Masuk</h3><p class="feature-card-desc">Buat akun gratis atau masuk dengan akun Google kamu.</p></div></div>
        <div class="col-md-4"><div class="feature-card"><div class="step-num">2</div><h3 class="feature-card-title">Pilih Menu</h3><p class="feature-card-desc">Cari menu favorit, tentukan jumlah, lalu tekan tombol Pesan.</p></div></div>
        <div class="col-md-4"><div class="feature-card"><div class="step-num">3</div><h3 class="feature-card-title">Ambil &amp; Beri Ulasan</h3><p class="feature-card-desc">Ambil pesananmu saat selesai, lalu bagikan ulasan untuk pelanggan lain.</p></div></div>
      </div>
    </div>
  </section>

  {{-- Partial view: data dari CRUD Pesanan (Query Builder) --}}
  @include('guest.partials._order-list', ['dataOrder' => $dataOrder])

  {{-- Partial view: data dari CRUD Ulasan (Eloquent) --}}
  @include('guest.partials._review-list', ['dataReview' => $dataReview])

  <!-- ===== CTA ===== -->
  <section class="pb-5" id="tentang">
    <div class="container">
      <div class="cta-banner text-center">
        <div class="position-relative">
          <h2 class="fw-bold mb-3">Siap pesan makan siang hari ini? 🍽️</h2>
          <p class="opacity-75 mb-4">Gabung sekarang, pilih menu favoritmu, dan nikmati tanpa antre.</p>
          @guest
            <a href="{{ url('/register') }}" class="btn btn-light px-5 py-3 me-2">Daftar Sekarang</a>
            <a href="{{ url('/auth') }}" class="btn btn-outline-light rounded-pill px-5 py-3 fw-bold">Masuk</a>
          @else
            <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('customer.menu') }}" class="btn btn-light px-5 py-3">
              {{ auth()->user()->isAdmin() ? 'Ke Dashboard Admin' : 'Pesan Sekarang' }}
            </a>
          @endguest
        </div>
      </div>
    </div>
  </section>
@endsection
