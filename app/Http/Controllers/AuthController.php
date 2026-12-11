
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route(
                $this->dashboardRouteFor(Auth::user())
            );
        }

        return view('login');
    }

    /**
     * Proses login pengguna.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Periksa username dan password.
        if (!Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            return back()
                ->withErrors([
                    'username' => 'Username atau password salah.',
                ])
                ->onlyInput('username');
        }

        // Regenerasi session setelah login berhasil.
        $request->session()->regenerate();

        $user = Auth::user();

        // Periksa hak akses berdasarkan role.
        $allowedRoles = [
            User::ROLE_SUPER_ADMIN,
            User::ROLE_PENGADUAN_ADMIN,
            User::ROLE_PAKTA_ADMIN,
            User::ROLE_KEPALA,
        ];

        if (!in_array($user->role, $allowedRoles, true)) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('admin.login')
                ->withErrors([
                    'username' => 'Akun ini tidak memiliki akses ke halaman admin BPMSPH.',
                ]);
        }

        // Bersihkan status dashboard sebelumnya.
        $request->session()->forget('super_dashboard_charts_seen');

        // Arahkan pengguna sesuai role.
        return redirect()->route(
            $this->dashboardRouteFor($user)
        );
    }

    /**
     * Menentukan dashboard berdasarkan role.
     */
    private function dashboardRouteFor(User $user): string
    {
        if ($user->role === User::ROLE_PAKTA_ADMIN) {
            return 'pakta.admin.dashboard';
        }

        if (in_array($user->role, [
            User::ROLE_SUPER_ADMIN,
            User::ROLE_PENGADUAN_ADMIN,
            User::ROLE_KEPALA,
        ], true)) {
            return 'admin.dashboard';
        }

        abort(403, 'Anda tidak memiliki akses ke halaman admin BPMSPH.');
    }

    /**
     * Menampilkan konfirmasi logout.
     */
    public function showLogoutConfirmation()
    {
        return view('admin.logout-confirmation');
    }

    /**
     * Proses logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login');
    }
}
