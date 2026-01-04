<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ibu;
use App\Models\Balita;
use App\Models\Vaksin;
use App\Models\Penimbangan;
use App\Models\Imunisasi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    // DASHBOARD ADMIN/KADER
    public function index()
    {
        $data = [
            'total_ibu'    => Ibu::count(),
            'total_balita' => Balita::count(),
            'total_vaksin' => Vaksin::count(),
            'total_timbang'=> Penimbangan::count(),
        ];

        return view('dashboard.admin', $data);
    }

    // DASHBOARD IBU
    public function index_ibu() {
        $user = Auth::user();
        // Eager loading relasi biar cepet dan gak error
        $semua_anak = \App\Models\Balita::with(['penimbangan', 'imunisasi.vaksin'])
                    ->where('user_id', $user->id)
                    ->get();

        return view('dashboard.ibu', compact('semua_anak'));
    }

    // FORM GANTI PASSWORD
    public function form_password()
    {
        return view('auth.ganti_password');
    }

    // UPDATE PASSWORD
    public function update_password(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:6|confirmed', // harus ada input new_password_confirmation
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Cek password lama
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Password lama salah!');
        }

        // Update password baru
        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        // Redirect sesuai role
        return $user->role === 'ibu'
            ? redirect()->route('dashboard.ibu')->with('success', 'Password berhasil diganti!')
            : redirect()->route('dashboard')->with('success', 'Password berhasil diganti!');
    }
}
