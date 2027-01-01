{{--
  BLADE COMPONENT: <x-product-card :product="$product" mode="guest|customer" />
  Dipakai di: halaman guest (home) dan area pelanggan (beranda & menu) -> satu desain, tidak diulang-ulang.
  Data     : Product (Eloquent) + relasi category, images, dan reviews_avg_rating (withAvg)
--}}
@props(['product', 'mode' => 'guest'])

@php
  $images = $product->images;
  $first  = $images->first();
  $rating = $product->reviews_avg_rating;
  $habis  = $product->stock < 1;
  $tipis  = ! $habis && $product->stock <= 5;
  $isAdmin = auth()->check() && auth()->user()->isAdmin();
@endphp

<article class="menu-card">
  <div class="menu-card-img">
    @if ($images->count() > 1)
      {{-- Banyak gambar (hasil multiple upload) -> carousel --}}
      <div id="carousel-{{ $mode }}-{{ $product->product_id }}" class="carousel slide" data-bs-ride="false">
        <div class="carousel-inner">
          @foreach ($images as $img)
            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
              <img src="{{ $img->url() }}" alt="{{ $product->name }}" loading="lazy">
            </div>
          @endforeach
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carousel-{{ $mode }}-{{ $product->product_id }}" data-bs-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carousel-{{ $mode }}-{{ $product->product_id }}" data-bs-slide="next">
          <span class="carousel-control-next-icon"></span>
        </button>
      </div>
    @elseif ($first)
      <img src="{{ $first->url() }}" alt="{{ $product->name }}" loading="lazy">
    @elseif (is_file(public_path($default = 'assets-guest/menu/'.\Illuminate\Support\Str::slug($product->name).'.jpg')))
      <img src="{{ asset($default) }}" alt="{{ $product->name }}" loading="lazy">
    @else
      <div class="no-img"><i class="bi bi-image"></i></div>
    @endif

    <span class="menu-card-cat">{{ $product->category?->emoji() }} {{ $product->category?->name ?? '-' }}</span>

    @if ($rating)
      <span class="menu-card-rating"><i class="bi bi-star-fill"></i> {{ number_format($rating, 1) }}</span>
    @endif

    @if ($habis)
      <div class="menu-card-sold">HABIS</div>
    @endif
  </div>

  <div class="menu-card-body">
    <h3 class="menu-card-title">{{ $product->name }}</h3>
    <p class="menu-card-desc">{{ $product->description ?: 'Menu favorit dari dapur Kantinku.' }}</p>

    <div class="menu-card-foot">
      <div>
        <div class="menu-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
        <div class="menu-stock {{ $tipis ? 'low' : '' }}">
          @if ($habis) Stok habis @elseif ($tipis) Tinggal {{ $product->stock }} lagi @else Stok {{ $product->stock }} @endif
        </div>
      </div>

      @if ($mode === 'customer')
        <button type="button" class="btn-order" {{ $habis ? 'disabled' : '' }}
                data-bs-toggle="modal" data-bs-target="#orderModal"
                data-id="{{ $product->product_id }}"
                data-name="{{ $product->name }}"
                data-price="{{ (int) $product->price }}"
                data-stock="{{ $product->stock }}"
                data-img="{{ $first?->url() }}">
          <i class="bi bi-bag-plus me-1"></i> Pesan
        </button>
      @elseif ($isAdmin)
        <a href="{{ route('product.edit', $product->product_id) }}" class="btn-order"><i class="bi bi-pencil me-1"></i> Kelola</a>
      @else
        <a href="{{ route('auth') }}" class="btn-order"><i class="bi bi-box-arrow-in-right me-1"></i> Login</a>
      @endif
    </div>
  </div>
</article>
