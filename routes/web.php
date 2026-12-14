<?php

use App\Http\Controllers\Admin\AlternatifController;
use App\Http\Controllers\Admin\KriteriaController;
use App\Http\Controllers\Admin\PenilaianController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\RekomendasiController;
use Illuminate\Support\Facades\Route;

/*
| Halaman mahasiswa: bisa dibuka tanpa login.
*/
Route::get('/', [RekomendasiController::class, 'index'])->name('rekomendasi.index');
Route::get('/simulasi', [RekomendasiController::class, 'simulasi'])->name('rekomendasi.simulasi');
Route::get('/perhitungan', [RekomendasiController::class, 'perhitungan'])->name('rekomendasi.perhitungan');

/*
| Login admin. Percobaan login dibatasi 5 kali per menit.
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

/*
| Halaman admin: hanya untuk yang sudah login.
*/
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('alternatif', AlternatifController::class)
        ->except('show')
        ->parameters(['alternatif' => 'alternatif']);

    Route::resource('kriteria', KriteriaController::class)
        ->except('show')
        ->parameters(['kriteria' => 'kriteria']);

    Route::get('penilaian', [PenilaianController::class, 'edit'])->name('penilaian.edit');
    Route::put('penilaian', [PenilaianController::class, 'update'])->name('penilaian.update');
});
