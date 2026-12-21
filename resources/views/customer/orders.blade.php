@extends('layouts.customer.app')

@section('title', 'Pesanan Saya')

@section('content')
  <div class="mb-4">
    <span class="section-eyebrow mb-0">Riwayat</span>
    <h1 class="fw-bold fs-2 mb-1">Pesanan Saya</h1>
    <p class="mb-0">Pantau status pesanan dan beri ulasan setelah pesanan selesai.</p>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-4"><div class="stat-card"><div class="ico icon-orange"><i class="bi bi-bag"></i></div><div><div class="val">{{ $stat['total'] }}</div><div class="lbl">Total</div></div></div></div>
    <div class="col-4"><div class="stat-card"><div class="ico icon-blue"><i class="bi bi-hourglass-split"></i></div><div><div class="val">{{ $stat['active'] }}</div><div class="lbl">Aktif</div></div></div></div>
    <div class="col-4"><div class="stat-card"><div class="ico icon-green"><i class="bi bi-check2-circle"></i></div><div><div class="val">{{ $stat['done'] }}</div><div class="lbl">Selesai</div></div></div></div>
  </div>

  <div class="panel">
    @forelse ($dataOrder as $order)
      <div class="order-item flex-wrap">
        <div class="ico"><i class="bi bi-receipt"></i></div>
        <div class="flex-grow-1">
          <div class="fw-bold text-dark">{{ $order->product_name }}</div>
          <small class="text-muted">
            #{{ $order->order_id }} &middot; {{ $order->quantity }} porsi &middot;
            {{ \Carbon\Carbon::parse($order->order_date)->translatedFormat('d M Y') }}
          </small>
        </div>

        <div class="text-end">
          <div class="fw-bold text-dark mb-1">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
          <span class="status-pill status-{{ $order->status }}">{{ $order->status }}</span>
        </div>

        <div class="d-flex gap-2 ms-auto">
          @if ($order->status === 'Pending')
            <form action="{{ route('customer.order.cancel', $order->order_id) }}" method="POST"
                  onsubmit="return confirm('Batalkan pesanan ini?')">
              @csrf
              @method('PATCH')
              <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Batalkan</button>
            </form>
          @endif

          @if ($order->status === 'Selesai')
            @if (in_array($order->product_id, $reviewed))
              <span class="btn btn-sm btn-light rounded-pill px-3 disabled"><i class="bi bi-check2"></i> Sudah diulas</span>
            @else
              <button type="button" class="btn btn-sm btn-primary rounded-pill px-3"
                      data-bs-toggle="modal" data-bs-target="#reviewModal"
                      data-product="{{ $order->product_id }}" data-name="{{ $order->product_name }}">
                <i class="bi bi-star me-1"></i> Beri ulasan
              </button>
            @endif
          @endif
        </div>
      </div>
    @empty
      <div class="text-center text-muted py-5">
        <div style="font-size:3.5rem">🍽️</div>
        <h5 class="fw-bold mt-2 text-dark">Belum ada pesanan</h5>
        <p>Pesanan yang kamu buat akan muncul di sini.</p>
        <a href="{{ route('customer.menu') }}" class="btn btn-pill-primary px-4 py-2">Pesan Sekarang</a>
      </div>
    @endforelse
  </div>

  <div class="d-flex justify-content-center mt-4">
    {{ $dataOrder->links() }}
  </div>

  {{-- ===== Modal ulasan ===== --}}
  <div class="modal fade" id="reviewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
      <div class="modal-content">
        <form action="{{ route('customer.review.store') }}" method="POST" class="p-4">
          @csrf
          <input type="hidden" name="product_id" id="rv-product">

          <div class="d-flex justify-content-between align-items-start mb-1">
            <h4 class="fw-bold mb-0">Beri Ulasan</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <p class="text-muted mb-3" id="rv-name"></p>

          <div class="star-rating mb-3">
            @for ($i = 5; $i >= 1; $i--)
              <input type="radio" name="rating" id="star{{ $i }}" value="{{ $i }}" {{ $i === 5 ? 'checked' : '' }}>
              <label for="star{{ $i }}" title="{{ $i }} bintang">&#9733;</label>
            @endfor
          </div>

          <textarea name="comment" rows="3" maxlength="500" class="form-control mb-3" style="border-radius:14px"
                    placeholder="Ceritakan pengalamanmu (opsional)"></textarea>

          <button type="submit" class="btn btn-pill-primary w-100 py-3">Kirim Ulasan</button>
        </form>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('show.bs.modal', function (e) {
      if (e.target.id !== 'reviewModal' || !e.relatedTarget) return;
      document.getElementById('rv-product').value = e.relatedTarget.dataset.product;
      document.getElementById('rv-name').textContent = e.relatedTarget.dataset.name;
    });
  </script>
@endsection
