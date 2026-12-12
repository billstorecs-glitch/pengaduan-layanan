@extends('layouts.admin')

@section('title', 'Tambah Banner')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <a href="{{ route('admin.website.banners.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <h3 class="fw-bold mb-1">Tambah Banner</h3>
        <p class="text-muted mb-0">Tambahkan gambar baru untuk banner halaman Beranda.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.website.banners.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Gambar Banner <span class="text-danger">*</span></label>
                    <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp" required>
                    <small class="text-muted">Format JPG, JPEG, PNG, atau WEBP. Maksimal 3 MB.</small>
                    @error('image')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                @include('admin.website.banners._position-picker', [
                    'previewImageUrl' => null,
                    'positionX' => old('position_x', 50),
                    'positionY' => old('position_y', 40),
                    'imageInputName' => 'image',
                ])

<div class="mb-3">
    <label class="form-label fw-semibold">Judul Banner</label>
    <input type="text" name="title" class="form-control"
           value="{{ old('title') }}"
           placeholder="Contoh: Selamat Datang di">
    @error('title')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Teks Sorotan</label>
    <input type="text" name="highlight" class="form-control"
           value="{{ old('highlight') }}"
           placeholder="Contoh: BPMSPH">
    <small class="text-muted">Teks ini bisa ditampilkan dengan warna atau gaya khusus.</small>
    @error('highlight')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Deskripsi Banner</label>
    <textarea name="description" class="form-control" rows="3"
              placeholder="Masukkan deskripsi singkat banner">{{ old('description') }}</textarea>
    @error('description')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Keterangan Gambar</label>
                    <input type="text" name="alt_text" class="form-control" value="{{ old('alt_text') }}" placeholder="Contoh: Gedung BPMSPH">
                    @error('alt_text')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Urutan Banner</label>
                    <input type="number" name="sort_order" class="form-control" min="0" value="{{ old('sort_order', 1) }}">
                    <small class="text-muted">Angka lebih kecil akan tampil lebih dahulu.</small>
                    @error('sort_order')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" checked>
                    <label class="form-check-label fw-semibold" for="is_active">Aktifkan banner</label>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.website.banners.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Banner
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection