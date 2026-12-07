@extends('layouts.admin')

@section('title', 'Tambah Layanan')

@section('content')
<div class="container-fluid py-4">

    <div class="mb-4">
        <h4 class="fw-bold">Tambah Layanan</h4>
        <p class="text-muted">Masukkan informasi layanan yang akan ditampilkan di halaman publik.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('admin.website.services.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Judul Layanan <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name') }}" required>
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Subjudul</label>
                    <input type="text" name="subtitle" class="form-control"
                           value="{{ old('subtitle') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto / Logo Layanan</label>
                    <input type="file" name="image" class="form-control" accept="image/jpeg,image/png,image/webp">
                    <small class="text-muted">Format JPG, PNG, atau WEBP. Maksimal 3 MB.</small>
                    @error('image') <small class="text-danger d-block">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Link Layanan</label>
                    <input type="url" name="link" class="form-control"
                           value="{{ old('link') }}" placeholder="https://contoh.go.id">
                    @error('link') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Urutan Tampilan</label>
                    <input type="number" name="sort_order" class="form-control"
                           value="{{ old('sort_order', 0) }}" min="0">
                </div>

                <div class="form-check form-switch mb-4">
                    <input type="checkbox" name="is_active" value="1"
                           class="form-check-input" id="is_active" checked>
                    <label class="form-check-label" for="is_active">Tampilkan layanan di website</label>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Layanan
                    </button>
                    <a href="{{ route('admin.website.services.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection