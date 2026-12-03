@extends('layouts.admin')
@section('title', 'Edit Kategori')

@section('content')
<h4 class="fw-bold mb-4">Edit Kategori</h4>

<div class="card card-cf p-4" style="max-width: 540px;">
    <form method="POST" action="{{ route('admin.categories.update', $category) }}">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Kategori</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control" required>
        </div>
        <div class="form-check mb-4">
            <input type="checkbox" name="is_active" value="1" id="is_active" class="form-check-input" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
            <label for="is_active" class="form-check-label">Aktif</label>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-cf-primary">Perbarui</button>
            <a href="{{ route('admin.categories.index') }}" class="btn btn-cf-outline">Batal</a>
        </div>
    </form>
</div>
@endsection