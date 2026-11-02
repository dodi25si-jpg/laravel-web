@extends('layouts.admin.app')
@section('title', 'Tambah Pesanan')
@section('page-title', 'Tambah Pesanan')
@section('page-subtitle', 'Catat pesanan baru dari customer.')
@section('content')
<div class="card mb-4 col-md-8">
  <div class="card-body">
    <form action="{{ route('order.store') }}" method="POST">
      @csrf
      @include('admin.order._form')

      <div class="d-flex justify-content-between align-items-center mt-4">
        <a href="{{ route('order.index') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-success">Simpan Pesanan</button>
      </div>
    </form>
  </div>
</div>
@endsection
