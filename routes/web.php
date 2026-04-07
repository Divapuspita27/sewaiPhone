<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AlatController;
use App\Models\Alat;
use App\Http\Controllers\PeminjamanController;

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/
/*Route::get('/', function () {
    if (auth()->check()) {
        $role = auth()->user()->role;
        return match ($role) {
            'admin' => redirect()->route('admin.dashboard'),
            'petugas' => redirect()->route('petugas.dashboard'),
            default => redirect()->route('user.dashboard'),
        };
    }
    return view('welcome');
})->name('welcome');*/

Route::get('/', function () {
    $alat = Alat::latest()->get(); // ambil semua data alat dari database
    return view('welcome', compact('alat'));
});
/*
|--------------------------------------------------------------------------
| AUTH (LOGIN & REGISTER)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class,'showLogin'])->name('login');
    Route::post('/login', [AuthController::class,'login'])->name('login.process');
    Route::get('/register', [AuthController::class,'showRegister'])->name('register');
    Route::post('/register', [AuthController::class,'register'])->name('register.process');
});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/
Route::post('/logout', [AuthController::class,'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| DASHBOARD ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class,'index'])->name('admin.dashboard');
    Route::resource('/alat', AlatController::class);
});

/*
|--------------------------------------------------------------------------
| DASHBOARD PETUGAS
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:petugas'])->prefix('petugas')->group(function () {
    Route::get('/dashboard', [PetugasController::class,'index'])->name('petugas.dashboard');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD USER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:user'])->prefix('user')->group(function () {
    Route::get('/dashboard', [UserController::class,'index'])->name('user.dashboard');
});

Route::get('/produk/{id}', [UserController::class, 'detail'])->name('produk.detail');

Route::post('/peminjaman', [PeminjamanController::class, 'store'])
    ->name('peminjaman.store');

Route::get('/peminjaman', [PeminjamanController::class, 'index'])
    ->name('peminjaman.index');

Route::get('/peminjaman/riwayat/{nama}', [PeminjamanController::class, 'riwayat'])
    ->name('peminjaman.riwayat');
    
