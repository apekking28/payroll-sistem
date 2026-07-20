<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartemenController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PenggajianController;
use App\Http\Controllers\PotonganController;
use App\Http\Controllers\TunjanganController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root ke halaman login
Route::get('/', function () {
    return redirect()->route('login');
});

// Route Autentikasi (Bawaan manual)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Semua Route Sistem Dibungkus Middleware 'auth'
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('jabatan', JabatanController::class)->except(['show']);
    // Menjadi seperti ini (tambahkan parameter):
    Route::resource('departemen', DepartemenController::class)->except(['show'])
        ->parameters(['departemen' => 'departemen']);
    Route::resource('pegawai', PegawaiController::class);
    Route::resource('tunjangan', TunjanganController::class)->except(['show']);
    Route::resource('potongan', PotonganController::class)->except(['show']);

    // Rute penggajian
    Route::resource('penggajian', PenggajianController::class)->except(['edit', 'update']);

    // Rute Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

});
