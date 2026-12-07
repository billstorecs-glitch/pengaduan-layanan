
@extends('layouts.admin')

@section('title', 'Tambah Akun Admin')

@section('content')
<div class="dashboard-container">

    <div class="dashboard-header">
        <div>
            <h2>Tambah Akun</h2>
            <p class="text-muted">Buat akun dan tentukan hak aksesnya.</p>
        </div>

        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="chart-card">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}">
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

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
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="super_admin" @selected(old('role') === 'super_admin')>Super Admin</option>
                    <option value="admin_pengaduan" @selected(old('role') === 'admin_pengaduan')>Admin Pengaduan</option>
                    <option value="admin_pakta" @selected(old('role') === 'admin_pakta')>Admin Pakta</option>
                    <option value="kepala" @selected(old('role', 'kepala') === 'kepala')>Kepala Bagian</option>
                </select>
                @error('role')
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
