<?php

namespace App\Http\Controllers;

use App\Models\Ibu;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class IbuController extends Controller
{
    public function index()
    {
        $ibus = Ibu::get();
        return view('ibu.index', ['ibus' => $ibus]);
    }

    public function add()
    {
        return view('ibu.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|unique:users,nik',
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'no_hp' => 'required',
            'alamat' => 'required',
        ]);

        // 1. Simpan ke tabel users (untuk akun login)
        $user = \App\Models\User::create([
            'name' => $request->name,
            'nik' => $request->nik,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'ibu',
            'email_verified_at' => now(),
        ]);

        // 2. Simpan ke tabel ibus (untuk data profil)
        // Anggap modelnya bernama Ibu
        \App\Models\Ibu::create([
            'user_id' => $user->id, // Hubungkan ke ID user yang baru dibuat
            'nama_ibu' => $request->name,
            'nik_ibu' => $request->nik,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        return redirect('/ibu')->with('success', 'Data Ibu dan Akun berhasil dibuat!');
    }

    // public function edit($id)
    // {
    //     // Cari data ibu berdasarkan ID
    //     $ibu = \App\Models\Ibu::findOrFail($id); 
        
    //     // Kirim ke view edit
    //     return view('ibu.edit', compact('ibu'));
    // }
    //     public function edit($id)
    // {
    //     // Ambil data Ibu beserta relasi anaknya
    //     $ibu = \App\Models\User::with('anak')->findOrFail($id);
        
    //     return view('ibu.edit', compact('ibu'));
    // }
    //     public function edit($id)
    // {
    //     // Coba cek dulu, ID ini beneran ada gak di tabel users atau ibus?
    //     $ibu = \App\Models\User::with('anak')->find($id);

    //     if (!$ibu) {
    //         return "ID Ibu $id tidak ditemukan di database, cek lagi HeidiSQL Bang!";
    //     }

    //     return view('ibu.edit', compact('ibu'));
    // }

        public function edit($id)
    {
        // 1. Cari profil di tabel IBUS berdasarkan ID yang diklik
        $profil = \App\Models\Ibu::findOrFail($id);

        // 2. Ambil akun USER berdasarkan user_id yang ada di profil
        $ibu = \App\Models\User::with('anak')->find($profil->user_id);

        if (!$ibu) {
            return "Akun login tidak ditemukan. Pastikan kolom user_id di tabel ibus terisi ID dari tabel users!";
        }

        // 3. Gabungkan profil ke dalam objek ibu agar mudah dipanggil di Blade
        $ibu->no_hp = $profil->no_hp;
        $ibu->alamat = $profil->alamat;
        $ibu->nik_ibu = $profil->nik_ibu; // NIK dari tabel profil
        $ibu->id_profil = $profil->id;    // Simpan ID profil untuk keperluan update nanti

        return view('ibu.edit', compact('ibu'));
    }


// app/Http/Controllers/IbuController.php

    public function update(Request $request, $id)
    {
        $profil = \App\Models\Ibu::findOrFail($id);
        $user = \App\Models\User::findOrFail($profil->user_id);

        // Update data User
        $user->name = $request->nama_ibu;
        $user->nik = $request->nik_ibu;
        $user->save();

        // Update data Profil Ibu
        $profil->nama_ibu = $request->nama_ibu;
        $profil->nik_ibu = $request->nik_ibu;
        $profil->no_hp = $request->no_hp;
        $profil->alamat = $request->alamat;
        $profil->save();

        // LANGSUNG REDIRECT (Jangan pakai wasChanged untuk penentu redirect)
        return redirect('/ibu')->with('success', 'Data Ibu berhasil diproses!');
    }
    public function delete($id)
    {
        $ibu = Ibu::findOrFail($id);
        $ibu->delete();

        return redirect('/ibu');
    }

}