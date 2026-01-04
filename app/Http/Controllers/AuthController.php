<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // =========================
    // FORM LOGIN (SATU HALAMAN UNTUK SEMUA ROLE)
    // =========================
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // =========================
    // PROSES LOGIN
    // =========================
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            /** @var \App\Models\User $user */
            $user = Auth::user();

            // Redirect sesuai role
            if (in_array($user->role, ['admin', 'kader'])) {
                return redirect()->route('dashboard');
            }

            if ($user->role === 'ibu') {
                return redirect()->route('dashboard.ibu');
            }

            // Logout jika role tidak valid
            Auth::logout();
            return back()->with('error', 'Role tidak valid.');
        }

        return back()->with('error', 'Email atau password salah.');
    }

    // =========================
    // LOGOUT
    // =========================
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
