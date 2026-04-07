<?php

namespace App\Http\Controllers;

use App\Models\Alat; // 🔥 WAJIB

class UserController extends Controller
{
    public function index()
    {
        return view('user.dashboard');
    }

    public function detail($id)
    {
        // 🔥 ambil data dari database, bukan array
        $alat = Alat::findOrFail($id);

        return view('user.detail', compact('alat'));
    }
}