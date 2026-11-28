@extends('layouts.guest.app')

@section('title', 'Reset Password')

@section('content')
<section class="auth-wrapper">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6 col-lg-5">
        <div class="auth-card">
          <h2 class="mb-1">Reset Password</h2>
          <p class="text-muted mb-4">Buat password baru untuk akun Anda.</p>

          <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-3">
              <label for="email" class="form-label fw-semibold">Email</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" id="email" name="email" value="{{ old('email', $email) }}"
                       class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com">
              </div>
              @error('email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
              <label for="password" class="form-label fw-semibold">Password Baru</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" id="password" name="password"
                       class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" autofocus>
              </div>
              @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
              <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password Baru</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                <input type="password" id="password_confirmation" name="password_confirmation"
                       class="form-control" placeholder="Ulangi password baru">
              </div>
            </div>

            <button type="submit" class="btn btn-auth w-100">Simpan Password Baru</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
