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
                <th>No HP</th>
                <td>{{ $pengaduan->telepon }}</td>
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

        </table>

    </div>

    <br>

    <div class="chart-card">

        <form
            action="{{ route('admin.pengaduan.update',$pengaduan->id) }}"
            method="POST">

            @csrf

            @method('PUT')

            <div class="row">

                <div class="col-md-6">

                    <label class="form-label">

                        Status Pengaduan

                    </label>

                    <select
                        name="status"
                        class="form-select">

                        <option
                            value="baru"
                            {{ $pengaduan->status=='baru' ? 'selected' : '' }}>

                            Baru

                        </option>

                        <option
                            value="diproses"
                            {{ $pengaduan->status=='diproses' ? 'selected' : '' }}>

                            Diproses

                        </option>

                        <option
                            value="selesai"
                            {{ $pengaduan->status=='selesai' ? 'selected' : '' }}>

                            Selesai

                        </option>

                    </select>

                </div>

            </div>

            <br>

            <button
                class="btn btn-primary">

                <i class="bi bi-check-circle"></i>

                Simpan Status

            </button>

            <a
                href="{{ route('admin.pengaduan.pdf',$pengaduan->id) }}"
                class="btn btn-danger">

                <i class="bi bi-file-earmark-pdf"></i>

                Unduh PDF

            </a>

        </form>

    </div>

</div>

@endsection