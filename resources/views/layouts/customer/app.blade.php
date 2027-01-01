<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Beranda') - Kantinku</title>

  {{-- css khusus pelanggan --}}
  @include('layouts.customer.css')
</head>

<body style="background: var(--bg-light);">

  {{-- navbar pelanggan --}}
  @include('layouts.customer.navbar')

  {{-- flash data (success / error / validasi) --}}
  @include('layouts.guest.alert')

  {{-- konten halaman --}}
  <main class="py-4 py-lg-5">
    <div class="container">
      @yield('content')
    </div>
  </main>

  {{-- footer --}}
  @include('layouts.customer.footer')

  {{-- js --}}
  @include('layouts.guest.js')

  {{-- modal pesan menu (dipakai semua halaman pelanggan) --}}
  @include('customer.partials._order-modal')
  @include('layouts.notify')
</body>

</html>
