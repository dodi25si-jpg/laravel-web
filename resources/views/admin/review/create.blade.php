@extends('layouts.admin.app')
@section('title', 'Tambah Ulasan')
@section('page-title', 'Tambah Ulasan')
@section('page-subtitle', 'Catat ulasan customer untuk sebuah produk.')
@section('content')
<div class="card mb-4 col-md-8">
  <div class="card-body">
    <form action="{{ route('review.store') }}" method="POST">
      @csrf
      @include('admin.review._form')

      <div class="d-flex justify-content-between align-items-center mt-4">
        <a href="{{ route('review.index') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-success">Simpan Ulasan</button>
      </div>
    </form>
  </div>
</div>
@endsection
