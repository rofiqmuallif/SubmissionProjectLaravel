<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Response;
use App\Http\Controllers\PenjualanController;

Route::get('/Apipenjualan', [PenjualanController::class, 'listData']);