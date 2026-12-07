<?php

use Illuminate\Support\Facades\Route;
use Modules\Loan\Http\Controllers\LoanController;

/*
|--------------------------------------------------------------------------
| Route modul Loan (modul kedua, berelasi dengan Book & User)
|--------------------------------------------------------------------------
| store  : semua user login (AJAX / JSON)
| update & destroy : hanya admin & petugas
*/

Route::middleware('auth')->group(function () {
    Route::get('loans', [LoanController::class, 'index'])->name('loan.index');
    Route::post('loans', [LoanController::class, 'store'])->name('loan.store');
});

Route::middleware(['auth', 'role:admin,petugas'])->group(function () {
    Route::put('loans/{loan}', [LoanController::class, 'update'])->name('loan.update');
    Route::delete('loans/{loan}', [LoanController::class, 'destroy'])->name('loan.destroy');
});
