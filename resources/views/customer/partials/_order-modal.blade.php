{{--
  PARTIAL: Modal "Pesan Menu" (dipakai bersama oleh semua halaman pelanggan).
  Isi modal (nama, harga, gambar) diisi lewat JS dari atribut data-* tombol "Pesan" pada <x-product-card>.
  Form dikirim ke: POST /pesan  ->  Customer\OrderController@store
--}}
<div class="modal fade" id="orderModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
    <div class="modal-content">
      <form action="{{ route('customer.order.store') }}" method="POST">
        @csrf
        <input type="hidden" name="product_id" id="om-id">

        <img src="" alt="" id="om-img" class="order-modal-img">

        <div class="p-4">
          <div class="d-flex justify-content-between align-items-start mb-1">
            <h4 class="fw-bold mb-0" id="om-name">Menu</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
          </div>
          <div class="text-muted small mb-3">Rp <span id="om-price">0</span> / porsi &middot; stok <span id="om-stock">0</span></div>

          <label class="form-label fw-semibold small">Jumlah pesanan</label>
          <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="qty-box">
              <button type="button" id="om-minus" aria-label="Kurangi">&minus;</button>
              <input type="number" name="quantity" id="om-qty" value="1" min="1" max="20">
              <button type="button" id="om-plus" aria-label="Tambah">+</button>
            </div>
            <div class="text-end">
              <div class="small text-muted">Total</div>
              <div class="fs-4 fw-bold text-dark" id="om-total">Rp 0</div>
            </div>
          </div>

          <button type="submit" class="btn btn-pill-primary w-100 py-3">
            <i class="bi bi-bag-check me-1"></i> Pesan Sekarang
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  (function () {
    var price = 0, stock = 0;
    var qty = document.getElementById('om-qty');
    var fmt = function (n) { return new Intl.NumberFormat('id-ID').format(n); };

    function limit() { return Math.max(1, Math.min(20, stock || 20)); }
    function render() {
      var v = parseInt(qty.value, 10);
      if (isNaN(v) || v < 1) v = 1;
      if (v > limit()) v = limit();
      qty.value = v;
      document.getElementById('om-total').textContent = 'Rp ' + fmt(price * v);
    }

    document.addEventListener('show.bs.modal', function (e) {
      if (e.target.id !== 'orderModal' || !e.relatedTarget) return;
      var b = e.relatedTarget;
      price = parseInt(b.dataset.price, 10) || 0;
      stock = parseInt(b.dataset.stock, 10) || 0;
      document.getElementById('om-id').value = b.dataset.id;
      document.getElementById('om-name').textContent = b.dataset.name;
      document.getElementById('om-price').textContent = fmt(price);
      document.getElementById('om-stock').textContent = stock;
      var img = document.getElementById('om-img');
      img.style.display = b.dataset.img ? 'block' : 'none';
      img.src = b.dataset.img || '';
      qty.value = 1;
      render();
    });

    document.getElementById('om-minus').addEventListener('click', function () { qty.value = (parseInt(qty.value, 10) || 1) - 1; render(); });
    document.getElementById('om-plus').addEventListener('click', function () { qty.value = (parseInt(qty.value, 10) || 1) + 1; render(); });
    qty.addEventListener('input', render);
  })();
</script>
