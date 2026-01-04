<?php

namespace App\Http\Controllers;

use App\Models\Imunisasi;
use App\Models\Vaksin;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ImunisasiController extends Controller
{
    public function index()
    {
        // Ambil data imunisasi, balita, dan penimbangan terakhir sekaligus
        $imunisasis = \App\Models\Imunisasi::with(['balita.penimbanganTerakhir', 'vaksin'])->latest()->get();

        return view('imunisasi.index', compact('imunisasis'));
    }

    public function create()
    {
        $data_balita = \App\Models\Balita::all();
        $data_vaksin = \App\Models\Vaksin::where('stok', '>', 0)->get(); // Hanya vaksin yang ada stoknya

        return view('imunisasi.add', [
            'data_balita' => $data_balita,
            'data_vaksin' => $data_vaksin
        ]);
    }

    public function store(Request $request)
    {
        // 1. Simpan data imunisasi
        Imunisasi::create($request->all());

        // 2. Potong stok vaksin secara otomatis
        $vaksin = Vaksin::find($request->vaksin_id);
        if ($vaksin) {
            $vaksin->decrement('stok', 1); // Mengurangi stok sebanyak 1
        }

        return redirect('/imunisasi')->with('success', 'Data imunisasi berhasil dicatat dan stok vaksin diperbarui.');
    }

    public function delete($id)
    {
        $imunisasi = Imunisasi::findOrFail($id);
        $imunisasi->delete();

        return redirect('/imunisasi')->with('success', 'Data imunisasi berhasil dihapus.');
    }
    
    public function cetak_pdf()
    {
        try {
            $imunisasis = \App\Models\Imunisasi::with(['balita.penimbanganTerakhir', 'vaksin'])->latest()->get();

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('imunisasi.cetak_pdf', [
                'imunisasis' => $imunisasis,
                'tgl_cetak'  => date('d F Y')
            ]);

            // Pakai stream dulu buat ngetes!
            return $pdf->stream('laporan-imunisasi.pdf');
            
        } catch (\Exception $e) {
            // Kalau error, tampilkan tulisannya di layar
            return "Gagal membuat PDF: " . $e->getMessage();
        }
    }
}
