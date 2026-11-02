{{-- Form bersama create & edit Ulasan. $dataReview (opsional) = Model Review --}}
@php $r = $dataReview ?? null; @endphp

<div class="mb-3">
  <label for="customer_id" class="form-label fw-bold">Customer</label>
  <select name="customer_id" id="customer_id" class="form-select @error('customer_id') is-invalid @enderror">
    <option value="">-- Pilih Customer --</option>
    @foreach($dataCustomer as $c)
      <option value="{{ $c->customer_id }}" {{ old('customer_id', $r->customer_id ?? '') == $c->customer_id ? 'selected' : '' }}>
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
      <option value="{{ $p->product_id }}" {{ old('product_id', $r->product_id ?? '') == $p->product_id ? 'selected' : '' }}>
        {{ $p->name }}
      </option>
    @endforeach
  </select>
  @error('product_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
  <label for="rating" class="form-label fw-bold">Rating</label>
  <select name="rating" id="rating" class="form-select @error('rating') is-invalid @enderror">
    <option value="">-- Pilih Rating --</option>
    @for ($i = 5; $i >= 1; $i--)
      <option value="{{ $i }}" {{ old('rating', $r->rating ?? '') == $i ? 'selected' : '' }}>{{ $i }} &#9733;</option>
    @endfor
  </select>
  @error('rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-3">
  <label for="comment" class="form-label fw-bold">Komentar <span class="text-muted fw-normal">(opsional)</span></label>
  <textarea name="comment" id="comment" rows="3"
    class="form-control @error('comment') is-invalid @enderror"
    placeholder="Tulis ulasan singkat">{{ old('comment', $r->comment ?? '') }}</textarea>
  @error('comment')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
