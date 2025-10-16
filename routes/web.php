<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JadwalController;

Route::get('/', function () {
    return redirect()->route('jadwal.index');
});

Route::resource('jadwal', JadwalController::class);