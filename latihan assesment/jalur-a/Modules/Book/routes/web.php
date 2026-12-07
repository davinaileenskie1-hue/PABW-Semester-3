<?php

use Illuminate\Support\Facades\Route;
use Modules\Book\Http\Controllers\BookController;

/*
|--------------------------------------------------------------------------
| Route modul Book (modul utama)
|--------------------------------------------------------------------------
| Read  : semua user login
| CUD   : hanya admin & petugas (middleware role)
*/

Route::middleware('auth')->group(function () {
    Route::get('books', [BookController::class, 'index'])->name('book.index');

    // Harus dideklarasikan sebelum books/{book} agar tidak dianggap parameter
    Route::get('books/create', [BookController::class, 'create'])
        ->middleware('role:admin,petugas')
        ->name('book.create');

    Route::post('books', [BookController::class, 'store'])
        ->middleware('role:admin,petugas')
        ->name('book.store');

    Route::get('books/{book}', [BookController::class, 'show'])->name('book.show');

    Route::get('books/{book}/edit', [BookController::class, 'edit'])
        ->middleware('role:admin,petugas')
        ->name('book.edit');

    Route::put('books/{book}', [BookController::class, 'update'])
        ->middleware('role:admin,petugas')
        ->name('book.update');

    Route::delete('books/{book}', [BookController::class, 'destroy'])
        ->middleware('role:admin,petugas')
        ->name('book.destroy');
});
