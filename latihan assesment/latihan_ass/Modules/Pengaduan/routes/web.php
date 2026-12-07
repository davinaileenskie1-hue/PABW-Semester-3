<?php

use Illuminate\Support\Facades\Route;
use Modules\Pengaduan\Http\Controllers\PengaduanController;

/*
|--------------------------------------------------------------------------
| Route modul Pengaduan (modul kedua, berelasi dengan Fasilitas & User)
|--------------------------------------------------------------------------
| index  : semua user login (mahasiswa hanya melihat miliknya)
| store  : hanya mahasiswa (AJAX / JSON)
| update & destroy : hanya petugas
*/

Route::middleware('auth')->group(function () {
    Route::get('pengaduan', [PengaduanController::class, 'index'])->name('pengaduan.index');
    Route::post('pengaduan', [PengaduanController::class, 'store'])
        ->middleware('role:mahasiswa')
        ->name('pengaduan.store');
});

Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::put('pengaduan/{pengaduan}', [PengaduanController::class, 'update'])->name('pengaduan.update');
    Route::delete('pengaduan/{pengaduan}', [PengaduanController::class, 'destroy'])->name('pengaduan.destroy');
});
