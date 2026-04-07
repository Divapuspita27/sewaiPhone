<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use Illuminate\Http\Request;

class AlatController extends Controller
{
    public function index()
    {
        $alats = Alat::all();
        return view('alat.index', compact('alats'));
    }

    public function create()
    {
        return view('alat.create');
    }

    public function store(Request $request)
    {   
        $request->validate([
            'nama_alat' => 'required',
            'stok' => 'required|integer',
            'harga' => 'required|integer',
            'keterangan' => 'nullable',
             'gambar' => 'image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $gambar = null;

if ($request->hasFile('gambar')) {
    $gambar = $request->file('gambar')->store('gambar_alat', 'public');
}

        Alat::create([
            'nama_alat' => $request->nama_alat,
            'stok' => $request->stok,
            'harga' => $request->harga,
            'keterangan' => $request->keterangan,
            'gambar' => $gambar, // 🔥 INI YANG WAJIB
        ]);

        return redirect()->back()->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(Alat $alat)
    {
        return view('alat.edit', compact('alat'));
    }

   public function update(Request $request, Alat $alat)
{
    $request->validate([
        'nama_alat' => 'required',
        'stok' => 'required|integer',
        'harga' => 'required|integer',
        'keterangan' => 'nullable',
    ]);

    $alat->update($request->only('nama_alat', 'stok', 'harga', 'keterangan'));

    return redirect()
        ->route('alat.index')
        ->with('success', 'Alat berhasil diupdate');
}

    public function destroy(Alat $alat)
    {
        $alat->delete();

        return redirect()
            ->route('alat.index')
            ->with('success', 'Alat berhasil dihapus');
    }
}
