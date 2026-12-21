<footer class="footer-guest">
  <div class="container">
    <div class="row g-4 align-items-center">
      <div class="col-md-6">
        <div class="d-flex align-items-center gap-2 mb-2">
          <img src="{{ asset('assets-admin/images/kantinku.png') }}" alt="" height="30" class="rounded"
               onerror="this.style.display='none'">
          <strong class="fs-5">Kantinku</strong>
        </div>
        <p class="small mb-0">Pesan makanan, minuman, dan snack favoritmu dari kantin kampus tanpa antre.</p>
      </div>
      <div class="col-md-6 text-md-end small">
        <div class="mb-2 d-flex gap-4 justify-content-md-end">
          <a href="{{ url('/') }}#menu">Menu</a>
          <a href="{{ url('/') }}#pesanan">Pesanan</a>
          <a href="{{ url('/') }}#ulasan">Ulasan</a>
        </div>
        &copy; 2026 <strong>Kantinku</strong>. Hak Cipta Dilindungi.
      </div>
    </div>
  </div>
</footer>
