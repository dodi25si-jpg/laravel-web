{{--
  PARTIAL VIEW: Ulasan Pelanggan
  Sumber data : ELOQUENT (Review::with(['customer','product'])) dari GuestController@index
  Dipanggil   : @include('guest.partials._review-list', ['dataReview' => $dataReview])
--}}
<section class="py-5" id="ulasan">
  <div class="container">
    <div class="text-center section-header">
      <span class="section-eyebrow">Testimoni</span>
      <h2 class="section-title">Kata Mereka tentang Kantinku</h2>
      <p class="section-subtitle">Ulasan jujur dari pelanggan yang sudah mencoba menu kami.</p>
    </div>

    <div class="row g-4">
      @forelse ($dataReview as $review)
        @php
          // Relasi Eloquent: $review->customer & $review->product
          $nama = trim(($review->customer->first_name ?? 'Anonim').' '.($review->customer->last_name ?? ''));
        @endphp
        <div class="col-md-6 col-lg-4">
          <div class="feature-card">
            <div class="mb-2 text-warning">
              @for ($i = 1; $i <= 5; $i++)
                <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
              @endfor
            </div>
            <p class="feature-card-desc mb-3">&ldquo;{{ $review->comment ?: 'Tanpa komentar.' }}&rdquo;</p>
            <div class="d-flex align-items-center gap-3">
              <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold"
                   style="width:42px;height:42px;background:var(--primary-soft);color:var(--primary-hover);">
                {{ strtoupper(mb_substr($nama, 0, 1)) }}
              </div>
              <div class="lh-sm">
                <div class="fw-bold text-dark small">{{ $nama }}</div>
                <small class="text-muted">memesan {{ $review->product->name ?? '-' }}</small>
              </div>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12 text-center text-muted py-4">
          <i class="bi bi-star fs-1 d-block mb-2"></i>
          Belum ada ulasan.
        </div>
      @endforelse
    </div>
  </div>
</section>
