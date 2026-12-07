@extends('layouts.admin')

@section('title','Detail Pengaduan')

@section('content')

<div class="dashboard-container">

    <div class="dashboard-header">

        <div>

            <h2>Detail Pengaduan</h2>


        </div>

        <div>

            <a
                href="{{ route('admin.pengaduan.index') }}"
                class="btn btn-secondary">

                <i class="bi bi-arrow-left"></i>

                Kembali

            </a>

        </div>

    </div>

    @if(session('success'))

        <div class="alert alert-success">

            {{ session('success') }}

        </div>

    @endif

    <div class="chart-card">

        <table class="table">

            <tr>
                <th width="230">Nama Lengkap</th>
                <td>{{ $pengaduan->nama }}</td>
            </tr>

            <tr>
                <th>Jabatan</th>
                <td>{{ $pengaduan->jabatan }}</td>
            </tr>

            <tr>
                <th>Instansi</th>
                <td>{{ $pengaduan->instansi }}</td>
            </tr>

            <tr>
                <th>Email</th>
                <td>{{ $pengaduan->email }}</td>
            </tr>

            <tr>
                <th>Alamat</th>
                <td>{{ $pengaduan->alamat }}</td>
            </tr>

            <tr>
                <th>Kategori</th>
                <td>{{ $pengaduan->kategori }}</td>
            </tr>

            <tr>
                <th>Isi Kritik</th>
                <td>

                    {!! nl2br(e($pengaduan->kritik)) !!}

                </td>
            </tr>

            <tr>
                <th>Isi Saran</th>
                <td>

                    {!! nl2br(e($pengaduan->saran)) !!}

                </td>
            </tr>

            <tr>
                <th>Tanggal Pengaduan</th>
                <td>

                    {{ $pengaduan->created_at->format('d F Y H:i') }}

                </td>

            </tr>

            <tr>
                <th>Status Pengaduan</th>
                <td>
                    @if($pengaduan->statusForRole(auth()->user()->role) === 'baru')
                        <span class="badge bg-warning text-dark">Baru</span>
                    @elseif($pengaduan->statusForRole(auth()->user()->role) === 'diproses')
                        <span class="badge bg-primary">Diproses</span>
                    @else
                        <span class="badge bg-success">Selesai</span>
                    @endif
                </td>
            </tr>

        </table>

    </div>

    @if(auth()->user()->isPengaduanAdmin())

        <br>

        <div class="chart-card">

            <h5>Teruskan Pengaduan</h5>

            @if($pengaduan->kepala_id)
                <div class="alert alert-info">
                    Pengaduan sudah diteruskan kepada:
                    <strong>{{ $pengaduan->kepala->username }}</strong>
                </div>
            @endif

            <form
                action="{{ route('admin.pengaduan.teruskan', $pengaduan->id) }}"
                method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">

                    <label class="form-label">
                        Pilih Kepala Bagian
                    </label>

                    <select name="kepala_id" class="form-select" required>

                        <option value="">-- Pilih Kepala Bagian --</option>

                        @foreach($kepalaBagian as $kepala)
                            <option
                                value="{{ $kepala->id }}"
                                {{ $pengaduan->kepala_id == $kepala->id ? 'selected' : '' }}>

                                {{ $kepala->username }}

                            </option>
                        @endforeach

                    </select>

                    @error('kepala_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-send"></i>
                    Teruskan Pengaduan
                </button>

            </form>

        </div>

        @endif

    {{-- JAWABAN YANG DAPAT DILIHAT ADMIN --}}
    @if(auth()->user()->isPengaduanAdmin() && $pengaduan->jawaban)

        <br>

        <div class="chart-card">
            <h5>Jawaban Kepala Bagian</h5>

            <div class="alert alert-success">
                Pengaduan sudah dijawab.
            </div>

            <p>{!! nl2br(e($pengaduan->jawaban)) !!}</p>

            <p>
                <strong>Tanggal Dijawab:</strong>
                {{ $pengaduan->dijawab_at?->format('d F Y H:i') }}
            </p>

            <a href="{{ route('admin.pengaduan.pdf-jawaban', $pengaduan->id) }}"
               class="btn btn-primary">
                <i class="bi bi-file-earmark-pdf"></i>
                Unduh PDF Jawaban
            </a>
        </div>

    @endif

    {{-- FORM JAWABAN KEPALA BAGIAN --}}

    @if(auth()->user()->role === 'kepala' && (int) $pengaduan->kepala_id === (int) auth()->id())

        <br>

        <div class="chart-card">

            <h5>Jawaban Pengaduan</h5>

            @if($pengaduan->jawaban)

                <div class="alert alert-success">
                    Pengaduan ini sudah dijawab.
                </div>

                <p><strong>Jawaban:</strong></p>

                {!! nl2br(e($pengaduan->jawaban)) !!}

                <p class="mt-3">
                    <small>
                        Dijawab pada:
                        {{ $pengaduan->dijawab_at?->format('d F Y H:i') }}
                    </small>
                </p>

            @else

                <form
                    action="{{ route('admin.pengaduan.jawab', $pengaduan->id) }}"
                    method="POST">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label">Tulis Jawaban</label>

                        <textarea
                            name="jawaban"
                            class="form-control"
                            rows="6"
                            placeholder="Tulis jawaban untuk pengaduan ini..."
                            required>{{ old('jawaban') }}</textarea>

                        @error('jawaban')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-send"></i>
                        Kirim Jawaban
                    </button>

                </form>

            @endif

        </div>

    @endif

    <br>

    <a
        href="{{ route('admin.pengaduan.pdf',$pengaduan->id) }}"
        class="btn btn-primary">

        <i class="bi bi-file-earmark-pdf"></i>

        Unduh PDF

    </a>

</div>

@endsection