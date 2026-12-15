<?php

use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PenjualanController;
use Illuminate\Support\Facades\Route;

Route::get('/Apipenjualan', [PenjualanController::class, 'listData']);

Route::controller(PeminjamanController::class)->group(function () {
    Route::get('/inner', 'apiInner');
    Route::get('/left', 'apiLeft');
    Route::get('/right', 'apiRight');
    Route::get('/aktif', 'apiAktif');
    Route::get('/jumlah', 'apiJumlah');
});
