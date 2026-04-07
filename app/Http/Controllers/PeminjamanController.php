<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    public function store(Request $request)
    {
        // ✅ 1. Validasi input
        $request->validate([
            'alat_id' => 'required',
            'nama_peminjam' => 'required',
            'jumlah' => 'required|integer|min:1',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after:tanggal_pinjam',

             // ✅ TAMBAHAN BARU
        'no_telp' => 'required',
        'alamat' => 'required',
        'metode_pembayaran' => 'required',
        ]);

        // ✅ 2. Simpan ke tabel peminjaman
        DB::table('peminjaman')->insert([
            'alat_id' => $request->alat_id,
            'nama_peminjam' => $request->nama_peminjam,
            'jumlah' => $request->jumlah,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'created_at' => now(),

             // ✅ SIMPAN KE DATABASE
        'no_telp' => $request->no_telp,
        'alamat' => $request->alamat,
        'metode_pembayaran' => $request->metode_pembayaran,
        ]);

        // ✅ 3. Kurangi stok alat
        DB::table('alats')
            ->where('id', $request->alat_id)
            ->decrement('stok', $request->jumlah);

        // ✅ 4. Kembali ke halaman utama
        return redirect('/')->with('success', 'Peminjaman berhasil!');
    }
    public function index()
    {
        $data = DB::table('peminjaman')
            ->join('alats', 'peminjaman.alat_id', '=', 'alats.id')
            ->select('peminjaman.*', 'alats.nama_alat')
            ->get();

        return view('peminjaman.index', compact('data'));
    }

    /**
     * Tampilkan riwayat peminjaman berdasarkan nama peminjam yang diklik.
     */
    public function riwayat($namaPeminjam)
    {
        $riwayat = DB::table('peminjaman')
            ->join('alats', 'peminjaman.alat_id', '=', 'alats.id')
            ->select('peminjaman.*', 'alats.nama_alat')
            ->where('peminjaman.nama_peminjam', $namaPeminjam)
            ->orderByDesc('peminjaman.tanggal_pinjam')
            ->get();

        return view('peminjaman.riwayat', [
            'riwayat' => $riwayat,
            'namaPeminjam' => $namaPeminjam,
        ]);
    }
}
