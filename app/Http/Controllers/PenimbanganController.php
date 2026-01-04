<?php

namespace App\Http\Controllers;
use App\Models\Penimbangan;
use App\Models\Balita;
use Illuminate\Http\Request;

class PenimbanganController extends Controller
{
    public function index()
        {
            $penimbangans = Penimbangan::with('balita')->get();
            return view('penimbangan.index', [
                'penimbangans' => $penimbangans
            ]);   
        }

        public function add()
        {
            $data_balita = Balita::get(); 
            return view('penimbangan.add', ['data_balita' => $data_balita]);
        }

    public function store(Request $request)
        {
            Penimbangan::create([
                'balita_id'     => $request->balita_id,
                'tgl_timbang'   => $request->tgl_timbang,
                'berat_badan'   => $request->berat_badan,
                'tinggi_badan'  => $request->tinggi_badan,
                'keterangan'    => $request->keterangan,
                ]);
            return redirect('/penimbangan');
        }
    
    public function edit($id)
    {
        $penimbangan = \App\Models\Penimbangan::findOrFail($id);
        $balitas = \App\Models\Balita::all(); // Untuk dropdown ganti balita jika salah pilih
        
        return view('penimbangan.edit', compact('penimbangan', 'balitas'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'berat_badan' => 'required|numeric|min:1',
            'tinggi_badan' => 'required|numeric|min:1',
            'tgl_timbang' => 'required|date',
        ]);

        $data = \App\Models\Penimbangan::findOrFail($id);
        $data->update([
            'balita_id' => $request->balita_id,
            'berat_badan' => $request->berat_badan,
            'tinggi_badan' => $request->tinggi_badan,
            'tgl_timbang' => $request->tgl_timbang,
            'keterangan' => $request->keterangan,
        ]);

        return redirect('/penimbangan')->with('success', 'Data penimbangan berhasil diperbarui!');
    }
    public function delete($id)
    {
        $penimbangan = Penimbangan::findOrFail($id);
        $penimbangan->delete();

        return redirect('/penimbangan')->with('success', 'Data penimbangan berhasil dihapus!');
    }
}
