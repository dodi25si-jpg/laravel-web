@extends('layouts.admin.app')
@section('title', 'Tambah Produk')
@section('page-title', 'Tambah Produk')
@section('page-subtitle', 'Isi form di bawah ini untuk menambahkan produk ke kantin.')
@section('content')
<div class="card mb-4 col-md-8">
  <div class="card-body">
    <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="mb-3">
        <label for="name" class="form-label fw-bold">Nama Produk</label>
        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
          value="{{ old('name') }}" placeholder="Masukkan nama produk">
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label for="category_id" class="form-label fw-bold">Kategori</label>
        <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror">
          <option value="">-- Pilih Kategori --</option>
          @foreach($dataCategory as $category)
            <option value="{{ $category->category_id }}" {{ old('category_id') == $category->category_id ? 'selected' : '' }}>
              {{ $category->name }}
            </option>
          @endforeach
        </select>
        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label for="price" class="form-label fw-bold">Harga (Rp)</label>
        <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror"
          value="{{ old('price') }}" placeholder="Masukkan harga" min="0">
        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label for="stock" class="form-label fw-bold">Stok</label>
        <input type="number" name="stock" id="stock" class="form-control @error('stock') is-invalid @enderror"
          value="{{ old('stock') }}" placeholder="Masukkan stok" min="0">
        @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label for="images" class="form-label fw-bold">Gambar Produk <small class="text-muted fw-normal">(boleh lebih dari 1, maks. 5)</small></label>
        <input type="file" name="images[]" id="images" multiple accept="image/png,image/jpeg,image/webp"
          class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror">
        @error('images')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @foreach ($errors->get('images.*') as $messages)
          @foreach ($messages as $message)<div class="invalid-feedback d-block">{{ $message }}</div>@endforeach
        @endforeach
        <div class="form-text">JPG/PNG/WEBP, maksimal 2 MB per gambar. Tahan Ctrl/Shift untuk memilih banyak file.</div>
        <div id="images-preview" class="d-flex flex-wrap gap-2 mt-2"></div>
      </div>

      <div class="d-flex justify-content-between align-items-center mt-4">
        <a href="{{ route('product.index') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-success">Simpan Produk</button>
      </div>
    </form>
  </div>
</div>

<script>
  document.getElementById('images').addEventListener('change', function () {
    const box = document.getElementById('images-preview');
    box.innerHTML = '';
    Array.from(this.files).forEach(function (file) {
      const img = document.createElement('img');
      img.src = URL.createObjectURL(file);
      img.className = 'rounded border';
      img.style.cssText = 'width:90px;height:90px;object-fit:cover;';
      box.appendChild(img);
    });
  });
</script>
@endsection
