<nav class="navbar navbar-expand-lg navbar-guest sticky-top">
  <div class="container">
    <a class="brand-logo" href="{{ url('/') }}">
      <img src="{{ asset('assets-admin/images/kantinku.png') }}" alt="Kantinku Logo"
           onerror="this.src='https://cdn-icons-png.flaticon.com/512/562/562678.png'">
      <span>Kantinku</span>
    </a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link nav-link-custom {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-link-custom" href="{{ url('/') }}#pesanan">Pesanan</a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-link-custom" href="{{ url('/') }}#ulasan">Ulasan</a>
        </li>
        @guest
          <li class="nav-item">
            <a class="nav-link nav-link-custom {{ request()->is('auth') ? 'active' : '' }}" href="{{ url('/auth') }}">Login</a>
          </li>
          <li class="nav-item">
            <a class="nav-link nav-link-custom {{ request()->is('register') ? 'active' : '' }}" href="{{ url('/register') }}">Register</a>
          </li>
        @endguest
        @auth
          @if (auth()->user()->isAdmin())
            <li class="nav-item">
              <a class="nav-link nav-link-custom" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
            </li>
          @else
            <li class="nav-item">
              <a class="nav-link nav-link-custom" href="{{ route('customer.home') }}">Pilih Menu</a>
            </li>
          @endif
        @endauth
      </ul>

      <div class="d-flex align-items-center gap-2">
        @guest
          <a href="{{ url('/auth') }}" class="btn btn-outline-primary rounded-pill px-4">Masuk</a>
          <a href="{{ url('/register') }}" class="btn btn-primary rounded-pill px-4">Daftar Akun</a>
        @endguest

        @auth
          <div class="d-flex flex-column text-end lh-sm me-2">
            <span class="fw-semibold">{{ auth()->user()->name }}</span>
            <span class="badge bg-primary align-self-end mt-1">{{ auth()->user()->roleLabel() }}</span>
          </div>
          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger rounded-pill px-4">
              <i class="bi bi-box-arrow-right me-1"></i> Logout
            </button>
          </form>
        @endauth
      </div>
    </div>
  </div>
</nav>
