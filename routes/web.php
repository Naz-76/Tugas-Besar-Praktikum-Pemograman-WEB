<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BalitaController;
use App\Http\Controllers\IbuController;
use App\Http\Controllers\PenimbanganController;
use App\Http\Controllers\VaksinController;
use App\Http\Controllers\ImunisasiController;

/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| LOGIN (Satu Halaman Untuk Semua Role)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    // Halaman login
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    // Proses login
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN & KADER
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin:admin,kader'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Balita
    Route::get('/balita', [BalitaController::class, 'index'])->name('balita.index');
    Route::get('/balita/add', [BalitaController::class, 'add'])->name('balita.add');
    Route::post('/balita', [BalitaController::class, 'store'])->name('balita.store');
    Route::get('/balita/{id}', [BalitaController::class, 'show'])->name('balita.show');
    Route::get('/balita/{id}/edit', [BalitaController::class, 'edit'])->name('balita.edit');
    Route::put('/balita/{id}', [BalitaController::class, 'update'])->name('balita.update');
    Route::delete('/balita/{id}', [BalitaController::class, 'delete'])->name('balita.delete');

    // Form & simpan akun ibu
    Route::get('/balita/buat-akun/{id}', [BalitaController::class, 'buat_akun'])->name('balita.buat_akun');
    Route::post('/balita/simpan-akun/{id}', [BalitaController::class, 'simpan_akun'])->name('balita.simpan_akun');

    // Ibu
    Route::get('/ibu', [IbuController::class, 'index'])->name('ibu.index');
    Route::get('/ibu/add', [IbuController::class, 'add'])->name('ibu.add');
    Route::post('/ibu', [IbuController::class, 'store'])->name('ibu.store');
    Route::get('/ibu/{id}/edit', [IbuController::class, 'edit'])->name('ibu.edit');
    Route::put('/ibu/{id}', [IbuController::class, 'update'])->name('ibu.update');
    Route::delete('/ibu/{id}', [IbuController::class, 'delete'])->name('ibu.delete');

    // Penimbangan
    Route::get('/penimbangan', [PenimbanganController::class, 'index'])->name('penimbangan.index');
    Route::get('/penimbangan/add', [PenimbanganController::class, 'add'])->name('penimbangan.add');
    Route::post('/penimbangan', [PenimbanganController::class, 'store'])->name('penimbangan.store');
    Route::get('/penimbangan/{id}/edit', [PenimbanganController::class, 'edit'])->name('penimbangan.edit');
    Route::put('/penimbangan/{id}', [PenimbanganController::class, 'update'])->name('penimbangan.update');
    Route::delete('/penimbangan/{id}', [PenimbanganController::class, 'delete'])->name('penimbangan.delete');


    // Vaksin
    Route::get('/vaksin', [VaksinController::class, 'index'])->name('vaksin.index');
    Route::get('/vaksin/add', [VaksinController::class, 'add'])->name('vaksin.add');
    Route::post('/vaksin', [VaksinController::class, 'store'])->name('vaksin.store');
    Route::get('/vaksin/{id}/edit', [VaksinController::class, 'edit'])->name('vaksin.edit');
    Route::put('/vaksin/{id}', [VaksinController::class, 'update'])->name('vaksin.update');
    Route::delete('/vaksin/{id}', [VaksinController::class, 'delete'])->name('vaksin.delete');


    // Imunisasi
    Route::get('/imunisasi', [ImunisasiController::class, 'index'])->name('imunisasi.index');
    Route::get('/imunisasi/add', [ImunisasiController::class, 'create'])->name('imunisasi.add');
    Route::post('/imunisasi', [ImunisasiController::class, 'store'])->name('imunisasi.store');
    Route::delete('/imunisasi/{id}', [ImunisasiController::class, 'delete'])->name('imunisasi.delete');
    Route::get('/imunisasi/cetak-pdf', [ImunisasiController::class, 'cetak_pdf'])->name('imunisasi.cetak');

});

/*
| IBU
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin:ibu'])->group(function () {

    // Dashboard Ibu
    Route::get('/dashboard-ibu', [DashboardController::class, 'index_ibu'])
        ->name('dashboard.ibu');

    // Ganti password
    Route::get('/ganti-password', [DashboardController::class, 'form_password'])
        ->name('password.edit');
    Route::post('/ganti-password', [DashboardController::class, 'update_password'])
        ->name('password.update');
});
