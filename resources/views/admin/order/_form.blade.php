{{-- Form bersama create & edit Pesanan. $dataOrder (opsional) = object hasil Query Builder --}}
@php $o = $dataOrder ?? null; @endphp

<div class="mb-3">
  <label for="customer_id" class="form-label fw-bold">Customer</label>
  <select name="customer_id" id="customer_id" class="form-select @error('customer_id') is-invalid @enderror">
    <option value="">-- Pilih Customer --</option>
    @foreach($dataCustomer as $c)
      <option value="{{ $c->customer_id }}" {{ old('customer_id', $o->customer_id ?? '') == $c->customer_id ? 'selected' : '' }}>
        {{ $c->first_name }} {{ $c->last_name }}
      </option>
    @endforeach
  </select>
  @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
  <label for="product_id" class="form-label fw-bold">Produk</label>
  <select name="product_id" id="product_id" class="form-select @error('product_id') is-invalid @enderror">
    <option value="">-- Pilih Produk --</option>
    @foreach($dataProduct as $p)
      <option value="{{ $p->product_id }}" {{ old('product_id', $o->product_id ?? '') == $p->product_id ? 'selected' : '' }}>
        {{ $p->name }} (Rp {{ number_format($p->price, 0, ',', '.') }})
      </option>
    @endforeach
  </select>
  @error('product_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row">
  <div class="col-md-4 mb-3">
    <label for="quantity" class="form-label fw-bold">Jumlah</label>
    <input type="number" name="quantity" id="quantity" min="1"
      class="form-control @error('quantity') is-invalid @enderror"
      value="{{ old('quantity', $o->quantity ?? 1) }}">
    @error('quantity')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-4 mb-3">
    <label for="order_date" class="form-label fw-bold">Tanggal Pesan</label>
    <input type="date" name="order_date" id="order_date"
      class="form-control @error('order_date') is-invalid @enderror"
      value="{{ old('order_date', $o->order_date ?? date('Y-m-d')) }}">
    @error('order_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
  <div class="col-md-4 mb-3">
    <label for="status" class="form-label fw-bold">Status</label>
    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror">
      @foreach($statuses as $st)
        <option value="{{ $st }}" {{ old('status', $o->status ?? 'Pending') == $st ? 'selected' : '' }}>{{ $st }}</option>
      @endforeach
    </select>
    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
  </div>
</div>

<div class="form-text mb-2">Total harga dihitung otomatis (harga produk &times; jumlah).</div>
