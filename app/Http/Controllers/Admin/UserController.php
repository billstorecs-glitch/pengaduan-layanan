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
            auth()->check() && auth()->user()->isSuperAdmin(),
            403
        );
    }

    public function index()
    {
        $this->cekAdmin();

        $users = User::latest()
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
            'name' => ['nullable', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
           'role' => ['required', 'in:super_admin,admin_pengaduan,admin_pakta,kepala'],
        ]);

        User::create([
            'name' => $validated['name'] ?: $validated['username'],
            'username' => $validated['username'],
            'password' => $validated['password'],
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        $this->cekAdmin();

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $this->cekAdmin();

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:255',
                'unique:users,username,' . $user->id,
            ],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:super_admin,admin_pengaduan,admin_pakta,kepala'],
        ]);

        if ($user->isSuperAdmin() && $user->id === auth()->id() && $validated['role'] !== $user->role) {
            return back()
                ->withInput()
                ->withErrors(['role' => 'Anda tidak dapat mengubah role akun yang sedang digunakan.']);
        }

        if (
            $user->role === User::ROLE_KEPALA &&
            $user->pengaduanDiterima()->exists() &&
            $validated['role'] !== User::ROLE_KEPALA
        ) {
            return back()
                ->withInput()
                ->withErrors(['role' => 'Role tidak dapat diubah karena akun ini masih menangani pengaduan.']);
        }

        if (
    $user->isSuperAdmin() &&
    $validated['role'] !== User::ROLE_SUPER_ADMIN &&
    User::where('role', User::ROLE_SUPER_ADMIN)->count() <= 1
) {
            return back()
                ->withInput()
                ->withErrors(['role' => 'Tidak dapat mengubah role Super Admin terakhir.']);
        }

        $user->name = $validated['name'] ?: $validated['username'];
        $user->username = $validated['username'];
        $user->role = $validated['role'];

        if (!empty($validated['password'])) {
            $user->password = $validated['password'];
        }

        $user->save();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun berhasil diperbarui.');
    }

        public function destroy(User $user)
    {
        $this->cekAdmin();

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        if (
            $user->isSuperAdmin() &&
            User::where('role', User::ROLE_SUPER_ADMIN)->count() <= 1
        ) {
            return back()->with('error', 'Tidak dapat menghapus Super Admin terakhir.');
        }

        if ($user->pengaduanDiterima()->exists()) {
            return back()->with(
                'error',
                'Akun tidak bisa dihapus karena masih memiliki pengaduan.'
            );
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}