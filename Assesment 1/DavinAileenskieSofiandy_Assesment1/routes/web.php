<?php

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;

Route::get('home', function () {
    return view('home');
});

Route::get('tentang', fn() => view('tentang'));
Route::get('home', fn() => view('home'));
Route::get('monitoring', fn() => view('monitoring'));
Route::get('riwayat', fn() => view('MonitoringController'));
