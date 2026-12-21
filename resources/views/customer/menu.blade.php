@extends('layouts.customer.app')

@section('title', 'Menu')

@section('content')
  <div class="mb-4">
    <span class="section-eyebrow mb-0">Menu Lengkap</span>
    <h1 class="fw-bold fs-2 mb-1">Pilih menu favoritmu</h1>
    <p class="mb-0">Cari, filter, dan urutkan menu sesuai seleramu.</p>
  </div>

  {{-- ===== Search + Filter + Sort (GET, diproses di Customer\MenuController@index) ===== --}}
  <form action="{{ route('customer.menu') }}" method="GET" class="filter-bar mb-3">
    <div class="row g-2 align-items-center">
      <div class="col-lg-6">
        <div class="position-relative">
          <i class="bi bi-search position-absolute top-50 translate-middle-y ms-3 text-muted"></i>
          <input type="text" name="q" value="{{ $keyword }}" class="form-control ps-5" placeholder="Cari nama atau deskripsi menu...">
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <select name="sort" class="form-select" onchange="this.form.submit()">
          <option value="terbaru" @selected($sort === 'terbaru')>Terbaru</option>
          <option value="rating" @selected($sort === 'rating')>Rating tertinggi</option>
          <option value="termurah" @selected($sort === 'termurah')>Harga termurah</option>
          <option value="termahal" @selected($sort === 'termahal')>Harga termahal</option>
          <option value="nama" @selected($sort === 'nama')>Nama A-Z</option>
        </select>
      </div>
      <div class="col-6 col-lg-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary rounded-pill flex-fill">Cari</button>
        @if ($keyword !== '' || $activeCat || $sort !== 'terbaru')
          <a href="{{ route('customer.menu') }}" class="btn btn-outline-secondary rounded-pill" title="Reset filter"><i class="bi bi-x-lg"></i></a>
        @endif
      </div>
    </div>
    @if ($activeCat) <input type="hidden" name="category" value="{{ $activeCat }}"> @endif
  </form>

  {{-- Chip kategori --}}
  <div class="d-flex flex-wrap gap-2 mb-4">
    @php $chipQuery = array_filter(['q' => $keyword, 'sort' => $sort !== 'terbaru' ? $sort : null]); @endphp
    <a href="{{ route('customer.menu', $chipQuery) }}" class="cat-chip {{ ! $activeCat ? 'active' : '' }}">🍽️ Semua</a>
    @foreach ($dataCategory as $cat)
      <a href="{{ route('customer.menu', $chipQuery + ['category' => $cat->category_id]) }}"
         class="cat-chip {{ (string) $activeCat === (string) $cat->category_id ? 'active' : '' }}">
        {{ $cat->emoji() }} {{ $cat->name }} <span class="count">{{ $cat->products_count }}</span>
      </a>
    @endforeach
  </div>

  <p class="small text-muted mb-3">
    Menampilkan <strong>{{ $dataProduct->count() }}</strong> dari <strong>{{ $dataProduct->total() }}</strong> menu
    @if ($keyword !== '') untuk &ldquo;<strong>{{ $keyword }}</strong>&rdquo; @endif
  </p>

  {{-- ===== Grid menu (Blade Component) ===== --}}
  <div class="row g-4">
    @forelse ($dataProduct as $product)
      <div class="col-6 col-md-4 col-xl-3">
        <x-product-card :product="$product" mode="customer" />
      </div>
    @empty
      <div class="col-12">
        <div class="panel text-center py-5">
          <div style="font-size:3.5rem">🔍</div>
          <h4 class="fw-bold mt-2">Menu tidak ditemukan</h4>
          <p class="text-muted">Coba kata kunci lain atau reset filter.</p>
          <a href="{{ route('customer.menu') }}" class="btn btn-pill-primary px-4 py-2">Reset Filter</a>
        </div>
      </div>
    @endforelse
  </div>

  {{-- ===== Pagination ===== --}}
  <div class="d-flex justify-content-center mt-5">
    {{ $dataProduct->links() }}
  </div>
@endsection
