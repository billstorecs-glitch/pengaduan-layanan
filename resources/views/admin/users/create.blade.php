
@extends('layouts.admin')

@section('title', 'Tambah Akun Kepala Bagian')

@section('content')
<div class="dashboard-container">

    <div class="dashboard-header">
        <div>
            <h2>Tambah Akun Kepala Bagian</h2>
            <p class="text-muted">Buat username dan password untuk kepala bagian.</p>
        </div>

        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="chart-card">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input
                    type="text"
                    name="username"
                    class="form-control"
                    value="{{ old('username') }}"
                    required>

                @error('username')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required>

                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Konfirmasi Password</label>
                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    required>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Akun
            </button>
        </form>
    </div>

</div>
@endsection
