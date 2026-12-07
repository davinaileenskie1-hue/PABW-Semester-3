<?php

use Illuminate\Support\Facades\Route;
use Modules\Fasilitas\Http\Controllers\FasilitasController;

/*
|--------------------------------------------------------------------------
| Route modul Fasilitas (modul utama)
|--------------------------------------------------------------------------
| Read  : semua user login
| CUD   : hanya petugas (middleware role)
*/

Route::middleware('auth')->group(function () {
    Route::get('fasilitas', [FasilitasController::class, 'index'])->name('fasilitas.index');

    // Harus dideklarasikan sebelum fasilitas/{fasilitas} agar tidak dianggap parameter
    Route::get('fasilitas/create', [FasilitasController::class, 'create'])
        ->middleware('role:petugas')
        ->name('fasilitas.create');

    Route::post('fasilitas', [FasilitasController::class, 'store'])
        ->middleware('role:petugas')
        ->name('fasilitas.store');

    Route::get('fasilitas/{fasilitas}', [FasilitasController::class, 'show'])->name('fasilitas.show');

    Route::get('fasilitas/{fasilitas}/edit', [FasilitasController::class, 'edit'])
        ->middleware('role:petugas')
        ->name('fasilitas.edit');

    Route::put('fasilitas/{fasilitas}', [FasilitasController::class, 'update'])
        ->middleware('role:petugas')
        ->name('fasilitas.update');

    Route::delete('fasilitas/{fasilitas}', [FasilitasController::class, 'destroy'])
        ->middleware('role:petugas')
        ->name('fasilitas.destroy');
});
