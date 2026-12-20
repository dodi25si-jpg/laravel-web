@extends('layouts.admin.app')
@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')
@section('page-subtitle', 'Perbarui foto profil akun Anda.')
@section('content')
<div class="card mb-4 col-md-6">
  <div class="card-body text-center">
    <img id="photo-preview" src="{{ $user->photoUrl() }}" alt="{{ $user->name }}"
      class="rounded-circle border mb-3" style="width:140px;height:140px;object-fit:cover;">
    <h5 class="fw-bold mb-0">{{ $user->name }}</h5>
    <p class="text-muted">{{ $user->email }}</p>

    <form action="{{ route('profile.photo') }}" method="POST" enctype="multipart/form-data" class="text-start mt-4">
      @csrf
      @method('PUT')

      <label for="photo" class="form-label fw-bold">Ganti Foto Profil</label>
      <input type="file" name="photo" id="photo" accept="image/png,image/jpeg,image/webp"
        class="form-control @error('photo') is-invalid @enderror">
      @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
      <div class="form-text">JPG/PNG/WEBP, maksimal 2 MB.</div>

      <div class="d-flex justify-content-between align-items-center mt-4">
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-success">Simpan Foto</button>
      </div>
    </form>
  </div>
</div>
<script>
  document.getElementById('photo').addEventListener('change', function () {
    if (this.files && this.files[0]) {
      document.getElementById('photo-preview').src = URL.createObjectURL(this.files[0]);
    }
  });
</script>
@endsection
