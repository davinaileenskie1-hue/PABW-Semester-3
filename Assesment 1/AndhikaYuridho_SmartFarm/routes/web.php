<?php

use App\Http\Controllers\MonitoringController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/tentang', function () {
    return view('tentang');
})->name('tentang');

Route::get('/monitoring', function () {
    return view('monitoring');
})->name('monitoring');

Route::post('/hasil-monitoring', [MonitoringController::class, 'prosesData'])->name('hasil-monitoring');
Route::get('/riwayat', [MonitoringController::class, 'riwayat'])->name('riwayat');