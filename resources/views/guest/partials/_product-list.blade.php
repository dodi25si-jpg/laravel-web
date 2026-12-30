{{--
  PARTIAL VIEW: Menu Kantinku (memakai BLADE COMPONENT <x-product-card>)
  Sumber data : ELOQUENT (Product::with(['category','images'])->withAvg(...)) dari GuestController@index
  Dipanggil   : @include('guest.partials._product-list', ['dataProduct' => $dataProduct, 'dataCategory' => $dataCategory])
--}}
@php
  $cardMode = (auth()->check() && auth()->user()->isCustomer()) ? 'customer' : 'guest';
@endphp

<section class="py-5" id="menu">
  <div class="container">
    <div class="text-center section-header">
      <span class="section-eyebrow">Menu Kantinku</span>
      <h2 class="section-title">Mau makan apa hari ini?</h2>
      <p class="section-subtitle">Menu pilihan dengan rating terbaik dari pelanggan kami.</p>
    </div>

    {{-- Filter kategori (client-side, tanpa reload) --}}
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4" id="menuFilter">
      <button type="button" class="cat-chip active" data-filter="all">🍽️ Semua <span class="count">{{ $dataProduct->count() }}</span></button>
      @foreach ($dataCategory as $cat)
        <button type="button" class="cat-chip" data-filter="{{ $cat->category_id }}">
          {{ $cat->emoji() }} {{ $cat->name }} <span class="count">{{ $cat->products_count }}</span>
        </button>
      @endforeach
    </div>

    <div class="row g-4" id="menuGrid">
      @forelse ($dataProduct as $product)
        <div class="col-6 col-md-4 col-lg-3 menu-item" data-cat="{{ $product->category_id }}">
          <x-product-card :product="$product" :mode="$cardMode" />
        </div>
      @empty
        <div class="col-12 text-center text-muted py-4">
          <i class="bi bi-box-seam fs-1 d-block mb-2"></i>
          Belum ada menu.
        </div>
      @endforelse
    </div>

    <div class="text-center mt-5">
      @if ($cardMode === 'customer')
        <a href="{{ route('customer.menu') }}" class="btn btn-pill-primary px-5 py-3">Lihat Semua Menu <i class="bi bi-arrow-right ms-1"></i></a>
      @elseif (auth()->check())
        <a href="{{ route('product.index') }}" class="btn btn-pill-primary px-5 py-3">Kelola Menu</a>
      @else
        <a href="{{ route('auth') }}" class="btn btn-pill-primary px-5 py-3">Masuk untuk Memesan <i class="bi bi-arrow-right ms-1"></i></a>
      @endif
    </div>
  </div>
</section>

@push('scripts')
<script>
  document.querySelectorAll('#menuFilter .cat-chip').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.querySelectorAll('#menuFilter .cat-chip').forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');
      var f = btn.dataset.filter;
      document.querySelectorAll('#menuGrid .menu-item').forEach(function (el) {
        el.style.display = (f === 'all' || el.dataset.cat === f) ? '' : 'none';
      });
    });
  });
</script>
@endpush
