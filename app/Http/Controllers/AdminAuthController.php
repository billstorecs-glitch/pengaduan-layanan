<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            if (Auth::user()->role === User::ROLE_PAKTA_ADMIN) {
                return redirect()->route('pakta.admin.dashboard');
            }

            if (
                Auth::user()->isSuperAdmin() ||
                in_array(Auth::user()->role, [User::ROLE_KEPALA, User::ROLE_PENGADUAN_ADMIN], true)
            ) {
                return redirect()->route('admin.dashboard');
            }
        }

        return redirect()->route('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $credentials['role'] = 'admin_pakta';

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors([
                    'username' => 'Username atau password salah.',
                ])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        return redirect()->route('pakta.admin.dashboard');
    }

    public function showLogout()
    {
        return view('admin.logout');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
