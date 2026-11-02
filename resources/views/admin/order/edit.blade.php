@extends('layouts.admin.app')
@section('title', 'Edit Pesanan')
@section('page-title', 'Edit Pesanan')
@section('page-subtitle', 'Perbarui data pesanan.')
@section('content')
<div class="card mb-4 col-md-8">
  <div class="card-body">
    <form action="{{ route('order.update', $dataOrder->order_id) }}" method="POST">
      @csrf
      @method('PUT')
      @include('admin.order._form')

      <div class="d-flex justify-content-between align-items-center mt-4">
        <a href="{{ route('order.index') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-info">Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>
@endsection
