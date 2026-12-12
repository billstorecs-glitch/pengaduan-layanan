@extends('layouts.admin')

@section('title', 'Kelola Konten Website')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h3 class="fw-bold mb-1">Kelola Konten Website</h3>
            <p class="text-muted mb-0">
                Ubah informasi yang ditampilkan pada halaman publik BPMSPH.
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.website.services.index') }}"
               class="btn btn-outline-primary">
                <i class="bi bi-list-ul me-1"></i>
                Kelola Layanan Lainnya
            </a>

            <a href="{{ route('home') }}" target="_blank"
               class="btn btn-outline-primary">
                <i class="bi bi-box-arrow-up-right me-1"></i>
                Lihat Website
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert {{ session('success') === 'Tidak ada perubahan yang perlu disimpan.' ? 'alert-danger' : 'alert-success' }}">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali isian berikut:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="website-content-form"
          action="{{ route('admin.website.contents.update') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        {{-- BANNER BERANDA --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-images me-2 text-primary"></i>
                    Banner Beranda
                </h5>
            </div>

            <div class="card-body p-4">
                <div class="mb-4">
                    <label for="banner_image" class="form-label fw-semibold">
                        {{ $banner ? 'Ganti Gambar Banner' : 'Pilih Gambar Banner' }}
                    </label>

                    <input
                        type="file"
                        name="banner_image"
                        id="banner_image"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <small class="text-muted">
                        Format JPG, JPEG, PNG, atau WEBP.
                        Maksimal 3 MB. Kosongkan jika tidak ingin mengubah banner.
                    </small>
                </div>

                @if($banner)
                    @php
                        $bannerUrl = str_starts_with($banner->image, 'img/')
                            ? asset($banner->image)
                            : \Illuminate\Support\Facades\Storage::disk('public')->url($banner->image);
                    @endphp
                @else
                    @php
                        $bannerUrl = asset('img/home-hero.jpg');
                    @endphp
                @endif

                <div>
                    <label class="form-label fw-semibold">
                        {{ $banner ? 'Preview Banner Saat Ini' : 'Preview Banner Default' }}
                    </label>

                    <div>
                        <img
                            id="banner-preview"
                            src="{{ $bannerUrl }}"
                            alt="Banner BPMSPH"
                            style="width:100%; max-width:600px; height:220px; object-fit:cover; border-radius:10px;"
                        >
                    </div>
                </div>

            </div>
        </div>

        {{-- KONTEN WEBSITE --}}
        @forelse($contents as $group => $items)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        @switch($group)
                            @case('beranda')
                                Konten Beranda
                                @break
                            @case('kontak')
                                Konten Kontak
                                @break
                            @case('footer')
                                <i class="bi bi-layout-text-window-reverse me-2 text-primary"></i>
                                Pengaturan Footer
                                @break
                            @default
                                {{ str_replace('_', ' ', $group) }}
                        @endswitch
                    </h5>
                </div>

                <div class="card-body p-4">
                    @foreach($items as $item)
                        <div class="mb-4">
                            <label for="content-{{ $item->id }}"
                                   class="form-label fw-semibold">
                                {{ $item->label }}
                            </label>

                            @if($item->type === 'textarea')
                                <textarea
                                    name="contents[{{ $item->id }}]"
                                    id="content-{{ $item->id }}"
                                    class="form-control"
                                    rows="4"
                                >{{ old('contents.'.$item->id, $item->value) }}</textarea>
                            @else
                                <input
                                    type="text"
                                    name="contents[{{ $item->id }}]"
                                    id="content-{{ $item->id }}"
                                    class="form-control"
                                    value="{{ old('contents.'.$item->id, $item->value) }}"
                                >
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="alert alert-info">
                Belum ada konten yang terdaftar.
            </div>
        @endforelse

        {{-- SIMPAN --}}
        <div class="d-flex justify-content-end mb-4">
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-1"></i>
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('banner_image');
    const preview = document.getElementById('banner-preview');

    if (!input || !preview) return;

    input.addEventListener('change', function () {
        const file = input.files && input.files[0];
        if (!file) return;

        preview.src = URL.createObjectURL(file);
    });
});
</script>
@endsection
