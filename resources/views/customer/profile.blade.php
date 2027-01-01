@extends('layouts.customer.app')
@section('title', 'Profil Saya')

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-6">
    <h1 class="h3 fw-bold mb-3">Profil Saya</h1>

    <form action="{{ route('customer.profile.save') }}" method="POST" enctype="multipart/form-data" class="card border-0 shadow-sm rounded-4 p-4 mb-3">
      @csrf
      @method('PUT')
      <img id="preview" src="{{ $user->photoUrl() }}" alt="Foto profil" class="rounded-circle mx-auto mb-3" width="130" height="130" style="object-fit:cover">
      <label class="form-label fw-semibold" for="photo">Ganti foto (JPG, PNG, WEBP, maks. 2 MB)</label>
      <input type="file" name="photo" id="photo" class="form-control mb-3" accept="image/jpeg,image/png,image/webp"
             onchange="if (this.files[0]) document.getElementById('preview').src = URL.createObjectURL(this.files[0])">
      <label class="form-label fw-semibold" for="name">Nama</label>
      <input type="text" name="name" id="name" class="form-control mb-3" value="{{ old('name', $user->name) }}" required>
      <label class="form-label fw-semibold">Email</label>
      <input type="email" class="form-control mb-3" value="{{ $user->email }}" disabled>
      <button class="btn btn-primary">Simpan profil</button>
    </form>

    <form action="{{ route('profile.password-link') }}" method="POST" class="card border-0 shadow-sm rounded-4 p-4">
      @csrf
      <h2 class="h5 fw-bold">Ganti password</h2>
      <p class="mb-3">Kami kirim tautan ke email Anda. Akun Google juga bisa memakainya untuk membuat password.</p>
      <button class="btn btn-outline-primary">Kirim tautan ke email</button>
    </form>
  </div>
</div>
@endsection
