@extends('layouts.guest.app')

@section('title', 'Lupa Password')

@section('content')
<section class="auth-wrapper">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="auth-card">
          <h2 class="mb-1">Lupa Password</h2>
          <p class="text-muted mb-4">Masukkan email akun Anda. Kami akan mengirim tautan untuk membuat password baru.</p>

          <form action="{{ route('password.email') }}" method="POST">
            @csrf

            <div class="mb-4">
              <label for="email" class="form-label fw-semibold">Email</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" autofocus>
              </div>
              @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-auth w-100">Kirim Tautan Reset</button>
          </form>

          <p class="text-center text-muted small mt-4 mb-0">
            Ingat password? <a href="{{ route('auth') }}" class="fw-semibold text-decoration-none">Kembali ke login</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
