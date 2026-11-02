@extends('layouts.admin.app')
@section('title', 'Edit Ulasan')
@section('page-title', 'Edit Ulasan')
@section('page-subtitle', 'Perbarui data ulasan.')
@section('content')
<div class="card mb-4 col-md-8">
  <div class="card-body">
    <form action="{{ route('review.update', $dataReview->review_id) }}" method="POST">
      @csrf
      @method('PUT')
      @include('admin.review._form')

      <div class="d-flex justify-content-between align-items-center mt-4">
        <a href="{{ route('review.index') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-info">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>
@endsection
