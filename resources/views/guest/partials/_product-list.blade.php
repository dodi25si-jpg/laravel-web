{{--
  PARTIAL VIEW: Produk Kantin (dengan banyak gambar)
  Sumber data : ELOQUENT (Product::with(['category','images'])) dari GuestController@index
  Dipanggil   : @include('guest.partials._product-list', ['dataProduct' => $dataProduct])
--}}
<section class="py-5" id="produk">
  <div class="container">
    <div class="text-center section-header">
      <h2 class="section-title">Menu Kantinku</h2>
      <p class="section-subtitle">Produk terbaru dari kantin kami</p>
    </div>

    <div class="row g-4">
      @forelse ($dataProduct as $product)
        <div class="col-md-6 col-lg-3">
          <div class="feature-card h-100 p-0 overflow-hidden">

            @if ($product->images->count() > 1)
              {{-- Banyak gambar -> carousel --}}
              <div id="carousel-{{ $product->product_id }}" class="carousel slide" data-bs-ride="false">
                <div class="carousel-inner">
                  @foreach ($product->images as $img)
                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                      <img src="{{ $img->url() }}" class="d-block w-100" alt="{{ $product->name }}"
                        style="height:180px;object-fit:cover;">
                    </div>
                  @endforeach
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carousel-{{ $product->product_id }}" data-bs-slide="prev">
                  <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carousel-{{ $product->product_id }}" data-bs-slide="next">
                  <span class="carousel-control-next-icon"></span>
                </button>
              </div>
            @elseif ($product->images->count() === 1)
              <img src="{{ $product->images->first()->url() }}" class="d-block w-100" alt="{{ $product->name }}"
                style="height:180px;object-fit:cover;">
            @else
              <div class="d-flex align-items-center justify-content-center bg-light text-muted" style="height:180px;">
                <i class="bi bi-image fs-1"></i>
              </div>
            @endif

            <div class="p-3">
              <span class="badge bg-secondary mb-2">{{ $product->category->name ?? '-' }}</span>
              <h3 class="feature-card-title mb-1">{{ $product->name }}</h3>
              <div class="text-success fw-semibold">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
              <small class="text-muted">Stok: {{ $product->stock }}</small>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12 text-center text-muted py-4">
          <i class="bi bi-box-seam fs-1 d-block mb-2"></i>
          Belum ada produk.
        </div>
      @endforelse
    </div>
  </div>
</section>
