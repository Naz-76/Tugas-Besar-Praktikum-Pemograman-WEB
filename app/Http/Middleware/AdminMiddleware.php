<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Jika BELUM login
        if (!Auth::check()) {
            // Jika URL yang diminta mengandung kata 'admin', tendang ke login admin
            if ($request->is('admin/*') || $request->is('dashboard*')) {
                return redirect('/admin/login');
            }
            // Jika tidak, tendang ke login ibu
            return redirect('/login-ibu');
        }

        // 2. Jika SUDAH login, cek apakah Role-nya sesuai dengan yang diminta di Route
        $user = Auth::user();
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // 3. Jika Role TIDAK SESUAI (Misal Ibu maksa masuk area Admin)
        Auth::logout();
        return redirect($user->role === 'ibu' ? '/login-ibu' : '/admin/login')
            ->with('error', 'Akses ditolak! Role tidak sesuai.');
    }
}
