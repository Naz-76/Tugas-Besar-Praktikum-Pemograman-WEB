<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\Ibu;
use Illuminate\Http\Request;

class BalitaController extends Controller
{
    // /**
    //  * Display a listing of the resource.
    //  */
    public function index()
    {
        $balitas = Balita::get();
        return view('balita.index', [
            'balitas' => $balitas
        ]);   
    }

    // /**
    //  * Show the form for creating a new resource.
    //  */
    public function add()
    {
        // Ambil semua user yang perannya 'ibu'
        $users_ibu = \App\Models\User::where('role', 'ibu')->get();
        
        return view('balita.add', compact('users_ibu'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_balita' => 'required',
            'nik_balita' => 'required|unique:balitas',
            'user_id' => 'required', // ID Ibu dari dropdown
            'tgl_lahir' => 'required',
        ]);

        $namaFoto = null;
            if ($request->hasFile('foto_anak')) {
                $file = $request->file('foto_anak');
                $namaFoto = time() . '_' . $file->getClientOriginalName(); // Buat nama unik
                $file->move(public_path('uploads/balita'), $namaFoto); // Simpan ke folder public/images/anak
            }

        \App\Models\Balita::create([
            'nama_balita' => $request->nama_balita,
            'nik_balita' => $request->nik_balita,
            'tgl_lahir' => $request->tgl_lahir,
            'tempat_lahir' => $request->tempat_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'foto_anak' => $namaFoto,    
            'user_id' => $request->user_id, // Simpan ID user sebagai pemilik data anak
        ]);

        return redirect('/balita')->with('success', 'Data balita berhasil disimpan!');
    }
//      * Display the specified resource.
//      */
//     public function show(string $id)
//     {
//         //
//     }

//     /**
//      * Show the form for editing the specified resource.
//      */
    public function edit($id)
    {
        $balita = \App\Models\Balita::findOrFail($id);
        $data_ibu = \App\Models\Ibu::get();
        
        return view('balita.edit', [
            'balita' => $balita, 
            'data_ibu' => $data_ibu
        ]);
    }

//     /**
//      * Update the specified resource in storage.
//      */
    public function update(Request $request, string $id)
    {
        $balita = \App\Models\Balita::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('foto_anak')) {
            
            if ($balita->foto_anak && file_exists(public_path('uploads/balita/' . $balita->foto_anak))) {
                unlink(public_path('uploads/balita/' . $balita->foto_anak));
            }

            $file = $request->file('foto_anak');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $file->move(public_path('uploads/balita'), $nama_file);
            
            $data['foto_anak'] = $nama_file;
        } else {
           
            $data['foto_anak'] = $balita->foto_anak;
        }

        $balita->update($data);

        return redirect('/balita');
    }

//     /**
//      * Remove the specified resource from storage.
//      */
    public function delete(string $id)
    {
        $balita = \App\Models\Balita::findOrFail($id);
        $balita->delete(); 

    return redirect('/balita');
    }

        public function show($id)
        {
            // Mengambil data balita beserta relasi ibu dan riwayat penimbangan
            $balita = \App\Models\Balita::with(['ibu', 'penimbangan'])->findOrFail($id);
            
            return view('balita.show', [
                'balita' => $balita
            ]);
        }

}