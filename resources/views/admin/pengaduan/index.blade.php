@extends('layouts.admin')

@section('title','Data Pengaduan')

@section('content')

<div class="dashboard-container">

    <div class="dashboard-header">
        <div>
            <h2>Data Pengaduan</h2>
            <p class="text-muted">
                Daftar seluruh pengaduan yang telah dikirim pengguna.
            </p>
        </div>
        @if(auth()->user()->isPengaduanAdmin())
            <a href="{{ route('admin.pengaduan.export-excel') }}" class="btn btn-primary">
                <i class="bi bi-file-earmark-spreadsheet"></i>
                Unduh Excel
            </a>
        @endif
    </div>

    <div class="chart-card">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Instansi</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Penerusan</th>
                        <th>Jawaban</th>
                        <th>Unduh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pengaduans as $item)

                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->instansi }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td>{{ $item->created_at->format('d M Y') }}</td>

                        {{-- STATUS PENGADUAN --}}
                        <td>
                            @if($item->statusForRole(auth()->user()->role) == 'baru')
                                <span class="badge bg-warning text-dark">Baru</span>
                            @elseif($item->statusForRole(auth()->user()->role) == 'diproses')
                                <span class="badge bg-primary">Diproses</span>
                            @elseif($item->status == 'selesai')
                                <span class="badge bg-success">Selesai</span>
                            @endif
                        </td>

                        {{-- STATUS PENERUSAN --}}
                        <td>
                            @if($item->kepala_id)
                                <span class="badge bg-success">Sudah diteruskan</span>
                            @else
                                <span class="badge bg-warning text-dark">Belum diteruskan</span>
                            @endif
                        </td>

                        {{-- STATUS JAWABAN --}}
                        <td>
                            @if($item->jawaban)
                                <span class="badge bg-success">Sudah dijawab</span>
                            @else
                                <span class="badge bg-warning text-dark">Belum dijawab</span>
                            @endif
                        </td>

                        {{-- UNDUH PDF --}}
                        <td>
                            <a href="{{ route('admin.pengaduan.pdf',$item->id) }}"
                               class="btn btn-danger btn-sm">
                                <i class="bi bi-file-earmark-pdf"></i>
                            </a>
                        </td>

                        {{-- DETAIL --}}
                        <td>
                            <a href="{{ route('admin.pengaduan.show',$item->id) }}"
                               class="btn btn-primary btn-sm">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="10" class="text-center">
                            Belum ada data pengaduan.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
