@extends('layouts.admin')

@section('title', 'Edit Banner')

@section('content')
<div class="container-fluid py-4">
    <div class="mb-4">
        <a href="{{ route('admin.website.banners.index') }}" class="btn btn-outline-secondary btn-sm mb-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <h3 class="fw-bold mb-1">Edit Banner</h3>
        <p class="text-muted mb-0">Ubah gambar dan pengaturan banner Beranda.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            @php
                $imageUrl = str_starts_with($websiteBanner->image, 'img/')
                    ? asset($websiteBanner->image)
                    : \Illuminate\Support\Facades\Storage::disk('public')->url($websiteBanner->image);
            @endphp

            <form action="{{ route('admin.website.banners.update', $websiteBanner) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="form-label fw-semibold">Banner Saat Ini</label>
                    <div>
                        <img src="{{ $imageUrl }}" alt="{{ $websiteBanner->alt_text }}"
                             style="width:100%;max-width:600px;height:220px;object-fit:cover;border-radius:10px;">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Ganti Gambar Banner</label>
                    <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp">
                    <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar. Format JPG, JPEG, PNG, atau WEBP. Maksimal 3 MB.</small>
                    @error('image')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>


<div class="mb-3">
    <label class="form-label fw-semibold">Judul Banner</label>
    <input type="text" name="title" class="form-control"
           value="{{ old('title', $websiteBanner->title) }}"
           placeholder="Contoh: Selamat Datang di">
    @error('title')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Teks Sorotan</label>
    <input type="text" name="highlight" class="form-control"
           value="{{ old('highlight', $websiteBanner->highlight) }}"
           placeholder="Contoh: BPMSPH">
    <small class="text-muted">Teks ini bisa ditampilkan dengan warna atau gaya khusus.</small>
    @error('highlight')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-semibold">Deskripsi Banner</label>
    <textarea name="description" class="form-control" rows="3"
              placeholder="Masukkan deskripsi singkat banner">{{ old('description', $websiteBanner->description) }}</textarea>
    @error('description')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Keterangan Gambar</label>
                    <input type="text" name="alt_text" class="form-control"
                           value="{{ old('alt_text', $websiteBanner->alt_text) }}"
                           placeholder="Contoh: Gedung BPMSPH">
                    @error('alt_text')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Urutan Banner</label>
                    <input type="number" name="sort_order" class="form-control" min="0"
                           value="{{ old('sort_order', $websiteBanner->sort_order) }}">
                    @error('sort_order')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1"
                           id="is_active" {{ old('is_active', $websiteBanner->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="is_active">Aktifkan banner</label>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.website.banners.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection