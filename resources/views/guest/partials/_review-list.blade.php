{{--
  PARTIAL VIEW: Ulasan Pelanggan
  Sumber data : ELOQUENT (Review::with(['customer','product'])) dari GuestController@index
  Dipanggil   : @include('guest.partials._review-list', ['dataReview' => $dataReview])
--}}
<section class="py-5" id="ulasan">
  <div class="container">
    <div class="text-center section-header">
      <h2 class="section-title">Ulasan Pelanggan</h2>
      <p class="section-subtitle">Apa kata mereka tentang menu Kantinku</p>
    </div>

    <div class="row g-4">
      @forelse ($dataReview as $review)
        <div class="col-md-6 col-lg-4">
          <div class="feature-card">
            <div class="mb-2 text-warning">
              @for ($i = 1; $i <= 5; $i++)
                <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
              @endfor
            </div>
            <h3 class="feature-card-title mb-2">{{ $review->product->name ?? '-' }}</h3>
            <p class="feature-card-desc mb-3">"{{ $review->comment ?: 'Tanpa komentar.' }}"</p>
            <small class="text-muted">
              <i class="bi bi-person-circle me-1"></i>
              {{-- Relasi Eloquent: $review->customer --}}
              {{ $review->customer->first_name ?? 'Anonim' }} {{ $review->customer->last_name ?? '' }}
            </small>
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
