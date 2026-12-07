
@extends('layouts.admin')

@section('title', 'Kelola Akun')

@section('content')
<div class="dashboard-container">

    <div class="dashboard-header">
        <div>
            <h2>Kelola Akun</h2>
            <p class="text-muted">Kelola akun administrator dan kepala bagian.</p>
        </div>

        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus"></i> Tambah Akun
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="chart-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $users->firstItem() + $loop->index }}</td>
                            <td>{{ $user->name ?: '—' }}</td>
                            <td>{{ $user->username }}</td>
                            <td>
                                @switch($user->role)
                                    @case('super_admin') Super Admin @break
                                    @case('admin_pengaduan') Admin Pengaduan @break
                                    @case('admin_pakta') Admin Pakta @break
                                    @case('kepala') Kepala Bagian @break
                                    @default {{ $user->role }}
                                @endswitch
                            </td>
                            <td>
                                <a href="{{ route('admin.users.edit', $user->id) }}"
                                   class="btn btn-primary btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form
                                    action="{{ route('admin.users.destroy', $user->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus akun ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-primary btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada akun.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $users->links() }}
    </div>

</div>
@endsection
