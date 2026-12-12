
@extends('layouts.admin')

@section('title', 'Kelola Banner Beranda')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Kelola Banner Beranda</h3>
            <p class="text-muted mb-0">
                Atur gambar banner yang tampil pada halaman utama website BPMSPH.
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.website.contents.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <a href="{{ route('admin.website.banners.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                {{ $banners->count() === 1 ? 'Ganti Banner' : 'Tambah Banner' }}
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            Periksa kembali data yang dimasukkan.
        </div>
    @endif

    <div class="alert alert-info">
        <i class="bi bi-info-circle me-1"></i>
        Jika hanya ada satu banner aktif, gambar akan tampil diam.
        Jika ada beberapa banner aktif, gambar akan berganti secara otomatis.
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th width="70">Urutan</th>
                            <th width="220">Gambar</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($banners as $banner)
                            @php
                                $imageUrl = str_starts_with($banner->image, 'img/')
                                    ? asset($banner->image)
                                    : \Illuminate\Support\Facades\Storage::disk('public')->url($banner->image);
                            @endphp

                            <tr>
                                <td>{{ $banner->sort_order }}</td>

                                <td>
                                    <img src="{{ $imageUrl }}"
                                         alt="{{ $banner->alt_text }}"
                                         style="width:190px;height:85px;object-fit:cover;object-position:{{ $banner->position_x }}% {{ $banner->position_y }}%;border-radius:8px;">
                                </td>

                                <td>
                                    <div class="fw-bold">
                                        {{ $banner->title ?: 'Tanpa judul' }}
                                        <span class="text-primary">{{ $banner->highlight }}</span>
                                    </div>

                                    <div class="text-muted small mt-1">
                                        {{ $banner->description ?: 'Tanpa deskripsi' }}
                                    </div>

                                    <div class="text-muted small mt-1">
                                        Alt: {{ $banner->alt_text ?: '-' }}
                                    </div>
                                </td>

                                <td>
                                    @if($banner->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('admin.website.banners.edit', $banner) }}"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <button type="button"
                                            class="btn btn-sm btn-danger"
                                            data-bs-toggle="modal"
                                            data-bs-target="#hapusBanner{{ $banner->id }}">
                                        <i class="bi bi-trash"></i>
                                    </button>

                                    <div class="modal fade"
                                         id="hapusBanner{{ $banner->id }}"
                                         tabindex="-1"
                                         aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content border-0 shadow">
                                                <div class="modal-header">
                                                    <h5 class="modal-title fw-bold">Konfirmasi Hapus</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>

                                                <div class="modal-body text-center py-4">
                                                    <i class="bi bi-exclamation-triangle text-warning" style="font-size:3rem;"></i>
                                                    <h6 class="fw-bold mt-3">Yakin ingin menghapus banner ini?</h6>
                                                    <p class="text-muted mb-0">Banner akan dihapus dari halaman Beranda.</p>
                                                </div>

                                                <div class="modal-footer justify-content-center">
                                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>

                                                    <form action="{{ route('admin.website.banners.destroy', $banner) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada banner. Silakan tambahkan banner baru.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
