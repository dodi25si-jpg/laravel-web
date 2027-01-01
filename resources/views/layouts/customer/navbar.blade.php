<nav class="navbar navbar-expand-lg navbar-guest sticky-top">
  <div class="container">
    <a class="brand-logo" href="{{ route('customer.home') }}">
      <img src="{{ asset('assets-admin/images/kantinku.png') }}" alt="Kantinku Logo"
           onerror="this.src='https://cdn-icons-png.flaticon.com/512/562/562678.png'">
      <span>Kantin<em>ku</em></span>
    </a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCustomer">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarCustomer">
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link nav-link-custom {{ request()->routeIs('customer.home') ? 'active' : '' }}" href="{{ route('customer.home') }}">
            <i class="bi bi-house-heart me-1"></i> Beranda
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-link-custom {{ request()->routeIs('customer.menu') ? 'active' : '' }}" href="{{ route('customer.menu') }}">
            <i class="bi bi-grid me-1"></i> Menu
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-link-custom {{ request()->routeIs('customer.orders') ? 'active' : '' }}" href="{{ route('customer.orders') }}">
            <i class="bi bi-receipt me-1"></i> Pesanan Saya
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-link-custom" href="{{ route('home') }}">
            <i class="bi bi-globe2 me-1"></i> Halaman Utama
          </a>
        </li>
      </ul>

      <div class="dropdown">
        <a href="#" class="user-chip dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
          <img src="{{ auth()->user()->photoUrl() }}" alt="Foto profil">
          <span class="d-flex flex-column">
            <span class="name">{{ auth()->user()->name }}</span>
            <span class="role">{{ auth()->user()->roleLabel() }}</span>
          </span>
        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 p-2">
          <li class="px-3 py-2 small text-muted">{{ auth()->user()->email }}</li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item rounded-3" href="{{ route('customer.profile') }}"><i class="bi bi-person-circle me-2"></i> Profil Saya</a></li>
          <li>
            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button type="submit" class="dropdown-item rounded-3 text-danger fw-semibold">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
              </button>
            </form>
          </li>
        </ul>
      </div>
    </div>
  </div>
</nav>
