@extends('layouts.customer.app')

@section('title', 'Beranda')

@section('content')
  {{-- ===== Hero sapaan + pencarian ===== --}}
  <div class="customer-hero mb-4">
    <h1 class="mb-2">Halo, {{ $firstName }}! 👋</h1>
    <p class="mb-4 fs-5">Mau makan apa hari ini? Cari menu favoritmu dan pesan sekarang.</p>

    <form action="{{ route('customer.menu') }}" method="GET" class="hero-search">
      <input type="text" name="q" placeholder="Cari nasi goreng, es teh, donat...">
      <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i> Cari</button>
    </form>
  </div>

  {{-- ===== Statistik pesanan pribadi ===== --}}
  <div class="row g-3 mb-4">
    <div class="col-md-4">
      <div class="stat-card">
        <div class="ico icon-orange"><i class="bi bi-bag-check"></i></div>
        <div><div class="val">{{ $stat['total'] }}</div><div class="lbl">Total pesanan</div></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card">
        <div class="ico icon-blue"><i class="bi bi-hourglass-split"></i></div>
        <div><div class="val">{{ $stat['active'] }}</div><div class="lbl">Sedang diproses</div></div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card">
        <div class="ico icon-green"><i class="bi bi-wallet2"></i></div>
        <div><div class="val">Rp {{ number_format($stat['spent'], 0, ',', '.') }}</div><div class="lbl">Total belanja</div></div>
      </div>
    </div>
  </div>

  {{-- ===== Kategori ===== --}}
  <div class="d-flex flex-wrap gap-2 mb-5">
    @foreach ($dataCategory as $cat)
      <a href="{{ route('customer.menu', ['category' => $cat->category_id]) }}" class="cat-chip">
        {{ $cat->emoji() }} {{ $cat->name }} <span class="count">{{ $cat->products_count }}</span>
      </a>
    @endforeach
    <a href="{{ route('customer.menu') }}" class="cat-chip ms-auto">Lihat semua <i class="bi bi-arrow-right"></i></a>
  </div>

  {{-- ===== Rekomendasi menu (Blade Component) ===== --}}
  <div class="d-flex justify-content-between align-items-end mb-3">
    <div>
      <span class="section-eyebrow mb-0">Rekomendasi</span>
      <h2 class="panel-title fs-3">Favorit pelanggan Kantinku</h2>
    </div>
    <a href="{{ route('customer.menu', ['sort' => 'rating']) }}" class="text-decoration-none fw-semibold small">Lihat lainnya <i class="bi bi-arrow-right"></i></a>
  </div>

  <div class="row g-4 mb-5">
    @foreach ($dataProduct as $product)
      <div class="col-6 col-lg-3">
        <x-product-card :product="$product" mode="customer" />
      </div>
    @endforeach
  </div>

  {{-- ===== Pesanan terakhir ===== --}}
  <div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="panel-title">Pesanan Terakhir</h2>
      <a href="{{ route('customer.orders') }}" class="text-decoration-none fw-semibold small">Semua pesanan <i class="bi bi-arrow-right"></i></a>
    </div>

    @forelse ($recentOrders as $order)
      <div class="order-item">
        <div class="ico"><i class="bi bi-receipt"></i></div>
        <div class="flex-grow-1">
          <div class="fw-bold text-dark">{{ $order->product_name }}</div>
          <small class="text-muted">{{ $order->quantity }} porsi &middot; {{ \Carbon\Carbon::parse($order->order_date)->translatedFormat('d M Y') }}</small>
        </div>
        <div class="text-end">
          <div class="fw-bold text-dark mb-1">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
          <span class="status-pill status-{{ $order->status }}">{{ $order->status }}</span>
        </div>
      </div>
    @empty
      <div class="text-center text-muted py-4">
        <div class="fs-1">🍽️</div>
        Belum ada pesanan. Yuk pesan menu pertamamu!
        <div class="mt-3"><a href="{{ route('customer.menu') }}" class="btn btn-pill-primary px-4 py-2">Lihat Menu</a></div>
      </div>
    @endforelse
  </div>
@endsection
