@extends('layouts.admin')
@section('title', 'Edit Produk')

@section('content')
<h4 class="fw-bold mb-4">Edit Produk</h4>

{{-- Foto yang sudah ada (form hapus dipisah agar tidak nested) --}}
@if ($product->images->isNotEmpty())
    <div class="card card-cf p-3 mb-4">
        <div class="fw-semibold small mb-2">Foto Saat Ini</div>
        <div class="d-flex flex-wrap gap-3">
            @foreach ($product->images as $img)
                <div class="text-center">
                    <img src="{{ asset('storage/' . $img->image_path) }}" class="rounded border border-cf d-block mb-1" style="width: 90px; height: 90px; object-fit: cover;">
                    <form method="POST" action="{{ route('admin.products.images.destroy', $img) }}" onsubmit="return confirm('Hapus foto ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger py-0 px-2">Hapus</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
@endif

<form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="card card-cf p-4 mb-4">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="category_id" class="form-select" required>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="description" rows="3" class="form-control">{{ old('description', $product->description) }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Tambah Foto Baru</label>
                <input type="file" name="images[]" multiple accept="image/*" class="form-control">
            </div>
            <div class="col-md-6 d-flex align-items-end">
                <div class="form-check">
                    <input type="checkbox" name="is_active" value="1" id="is_active" class="form-check-input" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                    <label for="is_active" class="form-check-label">Tampilkan di Katalog</label>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-cf p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">Varian Produk</h6>
            <button type="button" id="add-variant" class="btn btn-sm btn-cf-outline">+ Tambah Varian</button>
        </div>

        <div id="variants-wrapper" class="d-flex flex-column gap-2">
            @foreach ($product->variants as $i => $variant)
                <div class="row g-2 variant-row align-items-end">
                    <input type="hidden" name="variants[{{ $i }}][id]" value="{{ $variant->id }}">
                    <div class="col-md-3">
                        <input type="text" name="variants[{{ $i }}][size]" value="{{ $variant->size }}" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="variants[{{ $i }}][material]" value="{{ $variant->material }}" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="variants[{{ $i }}][price]" value="{{ $variant->price }}" min="0" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="variants[{{ $i }}][stock]" value="{{ $variant->stock }}" min="0" class="form-control" required>
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-outline-danger w-100 remove-variant">×</button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-cf-primary">Perbarui Produk</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-cf-outline">Batal</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
    let variantIndex = {{ $product->variants->count() }};
    document.getElementById('add-variant').addEventListener('click', () => {
        const wrapper = document.getElementById('variants-wrapper');
        const row = document.createElement('div');
        row.className = 'row g-2 variant-row align-items-end';
        row.innerHTML = `
            <div class="col-md-3"><input type="text" name="variants[${variantIndex}][size]" placeholder="Ukuran" class="form-control" required></div>
            <div class="col-md-3"><input type="text" name="variants[${variantIndex}][material]" placeholder="Bahan" class="form-control" required></div>
            <div class="col-md-3"><input type="number" name="variants[${variantIndex}][price]" min="0" placeholder="Harga" class="form-control" required></div>
            <div class="col-md-2"><input type="number" name="variants[${variantIndex}][stock]" min="0" placeholder="Stok" class="form-control" required></div>
            <div class="col-md-1"><button type="button" class="btn btn-outline-danger w-100 remove-variant">×</button></div>
        `;
        wrapper.appendChild(row);
        variantIndex++;
    });

    document.addEventListener('click', (e) => {
        if (e.target.classList.contains('remove-variant')) {
            const rows = document.querySelectorAll('.variant-row');
            if (rows.length > 1) e.target.closest('.variant-row').remove();
        }
    });
</script>
@endpush