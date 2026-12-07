<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route($this->dashboardRouteFor(Auth::user()));
        }

        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors([
                    'username' => 'Username atau password salah.'
                ])
                ->onlyInput('username');
        }

        $role = Auth::user()->role;

        if (!\in_array($role, [
    User::ROLE_SUPER_ADMIN,
    User::ROLE_PENGADUAN_ADMIN,
    User::ROLE_PAKTA_ADMIN,
    User::ROLE_KEPALA,
], true)) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors([
                    'username' => 'Akun ini tidak memiliki akses ke halaman admin BPMSPH.'
                ])
                ->onlyInput('username');
        }

        $request->session()->forget('super_dashboard_charts_seen');
        $request->session()->regenerate();

        return redirect()->route($this->dashboardRouteFor(Auth::user()));
    }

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

    public function showLogoutConfirmation()
    {
        return view('admin.logout-confirmation');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
