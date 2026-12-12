@extends('layouts.guest.app')

@section('title', 'Login')

@section('content')
<section class="auth-wrapper">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="auth-card">
          <h2 class="mb-1">Login</h2>
          <p class="text-muted mb-4">Masuk untuk melanjutkan ke dashboard.</p>

          <form action="{{ route('auth.login') }}" method="POST">
            @csrf

            <div class="mb-3">
              <label for="email" class="form-label fw-semibold">Email</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" autofocus>
              </div>
              @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
              <label for="password" class="form-label fw-semibold">Password</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password">
              </div>
              @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                <label class="form-check-label small" for="remember">Ingat saya</label>
              </div>
              <a href="{{ route('password.request') }}" class="small text-decoration-none">Lupa password?</a>
            </div>

            <button type="submit" class="btn btn-auth w-100">Masuk</button>
            <a href="{{ route('redirect.google') }}" class="btn btn-outline-primary w-100 mt-2">
              <i class="bi bi-google"></i> Masuk dengan Google
            </a>
          </form>

          <p class="text-center text-muted small mt-4 mb-0">
            Belum punya akun? <a href="{{ url('/register') }}" class="fw-semibold text-decoration-none">Daftar di sini</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
