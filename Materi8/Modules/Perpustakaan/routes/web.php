<?php

use Illuminate\Support\Facades\Route;
use Modules\Perpustakaan\Http\Controllers\BukuController;

/*
| Route modul Perpustakaan.
| Admin dan petugas boleh melihat serta menambah buku.
*/
Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::get('buku', [BukuController::class, 'index'])->name('buku.index');
    Route::get('buku/data', [BukuController::class, 'data'])->name('buku.data');
    Route::post('buku', [BukuController::class, 'store'])->name('buku.store');
});

/*
| Hanya admin yang boleh mengubah dan menghapus buku.
*/
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('buku/{buku}', [BukuController::class, 'show'])->name('buku.show');
    Route::put('buku/{buku}', [BukuController::class, 'update'])->name('buku.update');
    Route::delete('buku/{buku}', [BukuController::class, 'destroy'])->name('buku.destroy');
});
