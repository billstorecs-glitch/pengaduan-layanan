
@extends('layouts.admin')

@section('title', 'Edit Akun')

@section('content')
<div class="dashboard-container">

    <div class="dashboard-header">
        <div>
            <h2>Edit Akun</h2>
            <p class="text-muted">Ubah identitas, role, atau password akun.</p>
        </div>

        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="chart-card">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name', $user->name) }}">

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
                    value="{{ old('username', $user->username) }}"
                    required>

                @error('username')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <option value="super_admin" @selected(old('role', $user->role) === 'super_admin')>Super Admin</option>
                    <option value="admin_pengaduan" @selected(old('role', $user->role) === 'admin_pengaduan')>Admin Pengaduan</option>
                    <option value="admin_pakta" @selected(old('role', $user->role) === 'admin_pakta')>Admin Pakta</option>
                    <option value="kepala" @selected(old('role', $user->role) === 'kepala')>Kepala Bagian</option>
                </select>

                @error('role')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <input
                    type="password"
                    name="password"
                    class="form-control">

                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti password.
                </small>

                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Konfirmasi Password Baru</label>
                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>
        </form>
    </div>

</div>
@endsection
