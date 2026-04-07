<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PetugasController extends Controller
{
    public function __construct()
    {
        // Pastikan hanya petugas yang bisa akses controller ini
        $this->middleware(['auth', 'role:petugas']);
    }

    /**
     * Dashboard Petugas
     */
    public function index()
    {
        return view('petugas.dashboard', [
            'user' => Auth::user(),
        ]);
    }
}
