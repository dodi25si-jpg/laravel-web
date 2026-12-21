{{--
  PARTIAL VIEW: Daftar Pesanan Terbaru
  Sumber data : QUERY BUILDER (DB::table('orders')->join(...)) dari GuestController@index
  Dipanggil   : @include('guest.partials._order-list', ['dataOrder' => $dataOrder])
--}}
<section class="py-5" id="pesanan" style="background: var(--bg-light);">
  <div class="container">
    <div class="text-center section-header">
      <span class="section-eyebrow">Aktivitas</span>
      <h2 class="section-title">Pesanan Terbaru</h2>
      <p class="section-subtitle">Lihat apa yang sedang dipesan pelanggan lain di Kantinku.</p>
    </div>

    <div class="row g-4">
      @forelse ($dataOrder as $order)
        <div class="col-md-6 col-lg-4">
          <div class="feature-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
              <div class="feature-icon-box icon-orange mb-0"><i class="bi bi-receipt"></i></div>
              <span class="status-pill status-{{ $order->status }}">{{ $order->status }}</span>
            </div>
            <h3 class="feature-card-title mb-1">{{ $order->product_name }}</h3>
            <p class="feature-card-desc mb-3">
              <i class="bi bi-person me-1"></i> {{ $order->first_name }}
              &middot; {{ $order->quantity }} porsi
            </p>
            <div class="d-flex justify-content-between align-items-center">
              <span class="fw-bold text-success">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
              <small class="text-muted">{{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}</small>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12 text-center text-muted py-4">
          <i class="bi bi-receipt fs-1 d-block mb-2"></i>
          Belum ada pesanan.
        </div>
      @endforelse
    </div>
  </div>
</section>
