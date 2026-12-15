<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Response;
use App\Models\Penjualan;

class PenjualanController extends Controller
{
    function listData()
    {
        $penjualan = Penjualan::all();
        return response()->json($penjualan);
    }
}