<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    private function cekAdmin()
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403
        );
    }

    public function index()
    {
        $this->cekAdmin();

        $users = User::where('role', 'kepala')
            ->latest()
            ->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $this->cekAdmin();

        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $this->cekAdmin();

        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'username' => $validated['username'],
            'password' => $validated['password'],
            'role' => 'kepala',
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun kepala bagian berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $this->cekAdmin();

        abort_unless($user->role === 'kepala', 404);

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $this->cekAdmin();

        abort_unless($user->role === 'kepala', 404);

        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:255',
                'unique:users,username,' . $user->id,
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->username = $validated['username'];

        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun kepala bagian berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $this->cekAdmin();

        abort_unless($user->role === 'kepala', 404);

        if ($user->pengaduanDiterima()->exists()) {
            return back()->with(
                'error',
                'Akun tidak bisa dihapus karena masih memiliki pengaduan.'
            );
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun kepala bagian berhasil dihapus.');
    }
}
