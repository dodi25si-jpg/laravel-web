@extends('layouts.admin.app')
@section('title', 'Data Pesanan')
@section('page-title', 'Manajemen Pesanan')
@section('page-subtitle', 'CRUD Pesanan memakai Query Builder (DB::table + join).')
@section('page-action')
  <a href="{{ route('order.create') }}" class="btn btn-primary rounded-pill px-4">
    <i class="bi bi-plus-lg me-1"></i> Tambah Pesanan
  </a>
@endsection

@section('content')
@php
  $statusBadge = ['Pending' => 'bg-warning text-dark', 'Diproses' => 'bg-info text-dark', 'Selesai' => 'bg-success', 'Dibatalkan' => 'bg-danger'];
@endphp
<div class="card mb-4">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h2 class="card-title mb-0">Daftar Pesanan</h2>
    <span class="badge bg-dark">Query Builder</span>
  </div>
  <div class="card-body p-0">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0" id="data-table">
        <thead class="table-light">
          <tr>
            <th class="ps-4">No</th>
            <th>Customer</th>
            <th>Produk</th>
            <th>Jumlah</th>
            <th>Total</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th class="text-end pe-4">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($dataOrder as $item)
            <tr class="data-row">
              <td class="ps-4 fw-semibold">{{ $loop->iteration }}</td>
              <td class="fw-bold text-dark">{{ $item->first_name }} {{ $item->last_name }}</td>
              <td>{{ $item->product_name }}</td>
              <td>{{ $item->quantity }}</td>
              <td class="text-success fw-semibold">Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
              <td>{{ \Carbon\Carbon::parse($item->order_date)->format('d M Y') }}</td>
              <td><span class="badge {{ $statusBadge[$item->status] ?? 'bg-secondary' }}">{{ $item->status }}</span></td>
              <td class="text-end pe-4">
                <a href="{{ route('order.edit', $item->order_id) }}" class="btn btn-info btn-sm">
                  <i class="bi bi-pencil-square me-1"></i> Edit
                </a>
                <form action="{{ route('order.destroy', $item->order_id) }}" method="POST" style="display:inline"
                  onsubmit="return confirm('Yakin ingin menghapus pesanan ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">
                    <i class="bi bi-trash me-1"></i> Hapus
                  </button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="text-center py-4 text-muted">
                <i class="bi bi-receipt fs-2 d-block mb-2"></i>
                Belum ada data pesanan tersedia.
              </td>
            </tr>
          @endforelse
          <tr id="no-result-row" class="d-none">
            <td colspan="8" class="text-center py-4 text-muted">
              <i class="bi bi-search fs-2 d-block mb-2"></i>
              Pesanan tidak ditemukan.
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
