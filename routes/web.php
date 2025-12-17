<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;

use App\Http\Controllers\Pegawai\PresensiController;
use App\Http\Controllers\Pegawai\IzinController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [LoginController::class, 'formLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout']);


Route::middleware(['auth','role:pegawai'])->group(function () {
    Route::get('/pegawai', fn() => view('pegawai.dashboard'));
});

Route::middleware(['auth','role:hrd'])->group(function () {
    Route::get('/hrd', fn() => view('hrd.dashboard'));
});

Route::middleware(['auth','role:manajerial'])->group(function () {
    Route::get('/manajerial', fn() => view('manajerial.dashboard'));
});

Route::middleware(['auth','role:pegawai'])->group(function () {

    Route::get('/pegawai/presensi',
        [PresensiController::class, 'index']
    )->name('presensi.index');

    Route::post('/pegawai/presensi',
        [PresensiController::class, 'store']
    )->name('presensi.store');

    Route::get('/pegawai/riwayat',
        [PresensiController::class, 'riwayat']
    )->name('presensi.riwayat');

    Route::get('/pegawai/izin', [IzinController::class, 'index'])
        ->name('izin.index');

    Route::post('/pegawai/izin', [IzinController::class, 'store'])
        ->name('izin.store');

});
// use App\Http\Controllers\Hrd\RekapController;
// use App\Http\Controllers\Hrd\RekapController;
// Route::middleware(['auth','role:hrd'])->group(function () {
//     Route::get('/hrd/rekap', [RekapController::class,'index']);
// });
use App\Http\Controllers\ManajerialController;
Route::middleware(['auth', 'role:manajerial'])->group(function() {
    Route::get('/manajerial', [ManajerialController::class, 'index'])->name('manajerial.dashboard');
    Route::get('/manajerial', [ManajerialController::class, 'index'])->name('manajerial.index');
    Route::get('/manajerial/create', [ManajerialController::class, 'create'])->name('manajerial.create');
    Route::post('/manajerial', [ManajerialController::class, 'store'])->name('manajerial.store');
    Route::get('/manajerial/cetak-pdf', [ManajerialController::class, 'cetakPdf'])->name('manajerial.cetakPdf');
});
