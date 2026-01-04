<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VaksinController extends Controller
{
    public function index()
    {
        $vaksins = \App\Models\Vaksin::get();
        return view('vaksin.index', [
            'vaksins' => $vaksins
        ]);
    }
    public function add()
    {
        return view('vaksin.add');
    }
    public function store(Request $request)
    {
        \App\Models\Vaksin::create([
            'nama_vaksin' => $request->nama_vaksin,
            'stok' => $request->stok,
        ]);
        return redirect('/vaksin');
    }

    public function edit($id)
    {
        $vaksin = \App\Models\Vaksin::findOrFail($id);
        return view('vaksin.edit', ['vaksin' => $vaksin]);
    }

    public function update($id, Request $request)
    {
        $vaksin = \App\Models\Vaksin::findOrFail($id);
        $vaksin->update([
            'nama_vaksin' => $request->nama_vaksin,
            'stok' => $request->stok,
        ]);
        return redirect('/vaksin');
    }   
    public function delete($id)
    {
        $vaksin = \App\Models\Vaksin::findOrFail($id);
        $vaksin->delete();
        return redirect('/vaksin');
    }
    
}
