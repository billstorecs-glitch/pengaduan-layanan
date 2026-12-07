@extends('layouts.admin')

@section('title', 'Layanan Lainnya')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h4 class="fw-bold mb-1">Layanan Lainnya</h4>
            <p class="text-muted mb-0">
                Kelola layanan dan informasi layanan BPMSPH yang tampil di halaman publik.
            </p>
        </div>

        <div class="d-flex gap-2">
    <a href="{{ route('admin.website.contents.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>

    <a href="{{ route('admin.website.services.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Layanan
    </a>
</div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="60">No.</th>
                            <th width="100">Foto</th>
                            <th>Nama Layanan</th>
                            <th>Link</th>
                            <th>Urutan</th>
                            <th>Status</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($services as $service)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if($service->image)
    @php
        $imageUrl = str_starts_with($service->image, 'img/')
            ? asset($service->image)
            : \Illuminate\Support\Facades\Storage::disk('public')->url($service->image);
    @endphp

    <img
        src="{{ $imageUrl }}"
        alt="{{ $service->name }}"
        style="width:65px;height:55px;object-fit:contain;"
        onerror="this.style.display='none';"
    >
@else
    <span class="text-muted">Tidak ada foto</span>
@endif
                                </td>
                                <td>
                                    <strong>{{ $service->name }}</strong>
                                    @if($service->subtitle)
                                        <div class="small text-muted">{{ $service->subtitle }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($service->link)
                                        <a href="{{ $service->link }}" target="_blank" rel="noopener">
                                            Buka link
                                        </a>
                                    @else
                                        <span class="text-muted">Belum ada link</span>
                                    @endif
                                </td>
                                <td>{{ $service->sort_order }}</td>
                                <td>
                                    @if($service->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('admin.website.services.edit', $service) }}"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    
<button type="button"
        class="btn btn-sm btn-danger"
        data-bs-toggle="modal"
        data-bs-target="#hapusLayanan{{ $service->id }}">
    <i class="bi bi-trash"></i>
</button>

<div class="modal fade" id="hapusLayanan{{ $service->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body text-center py-4">
                <i class="bi bi-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
                <h6 class="fw-bold mt-3">Yakin ingin menghapus layanan ini?</h6>
                <p class="text-muted mb-0">
                    Layanan <strong>{{ $service->name }}</strong> akan dihapus dari halaman publik.
                </p>
            </div>

            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                    Batal
                </button>

                <form action="{{ route('admin.website.services.destroy', $service) }}" method="POST">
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
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada layanan. Klik Tambah Layanan untuk membuat layanan baru.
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
BLADE