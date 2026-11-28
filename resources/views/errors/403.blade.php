@extends('layouts.guest.app')

@section('title', '403 - Akses Ditolak')

@section('content')
<section class="auth-wrapper">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-7 col-lg-5">
        <div class="auth-card text-center">
          <i class="bi bi-shield-lock text-danger" style="font-size: 3rem;"></i>
          <h2 class="mt-2 mb-1">403 - Akses Ditolak</h2>
          <p class="text-muted mb-4">{{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses ke halaman ini.' }}</p>
          <a href="{{ url('/') }}" class="btn btn-auth w-100">Kembali ke Beranda</a>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
