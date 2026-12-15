<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use App\Models\Peminjaman;

class PeminjamanController extends Controller
{
    public function inner()
    {
        $data = Peminjaman::join('anggotas', 'anggotas.id', '=', 'peminjamen.anggota_id')
            ->join('bukus', 'bukus.id', '=', 'peminjamen.buku_id')
            ->select('anggotas.nama', 'bukus.judul', 'peminjamen.tanggal_pinjam')
            ->get();

        return view('join.inner', compact('data'));
    }

    public function left()
    {
        $data = Anggota::leftJoin('peminjamen', 'anggotas.id', '=', 'peminjamen.anggota_id')
            ->leftJoin('bukus', 'peminjamen.buku_id', '=', 'bukus.id')
            ->select('anggotas.*', 'peminjamen.tanggal_pinjam')
            ->get();

        return view('join.left', compact('data'));
    }

    public function relasi()
    {
        $data = Peminjaman::with(['anggota', 'buku'])->get();

        return view('join.relasi', compact('data'));
    }

    public function aktif()
    {
        $data = Anggota::has('peminjaman')->get();

        return view('join.aktif', compact('data'));
    }

    public function jumlah()
    {
        $data = Anggota::withCount('peminjaman')->get();

        return view('join.jumlah', compact('data'));
    }

    // nambahin pertemuan ke 10

    public function apiInner()
    {
        $data = Peminjaman::join('anggotas', 'anggotas.id', '=', 'peminjamen.anggota_id')
            ->join('bukus', 'bukus.id', '=', 'peminjamen.buku_id')
            ->select('anggotas.nama', 'bukus.judul', 'peminjamen.tanggal_pinjam')
            ->get();

        return response()->json($data);
    }

    public function apiLeft()
    {
        $data = Anggota::leftJoin('peminjamen', 'anggotas.id', '=', 'peminjamen.anggota_id')
            ->leftJoin('bukus', 'bukus.id', '=', 'peminjamen.buku_id')
            ->select('anggotas.nama', 'bukus.judul', 'peminjamen.tanggal_pinjam')
            ->get();

        return response()->json($data);
    }

    public function apiRight()
    {
        $data = Peminjaman::rightJoin('bukus', 'bukus.id', '=', 'peminjamen.buku_id')
            ->leftJoin('anggotas', 'anggotas.id', '=', 'peminjamen.anggota_id')
            ->select('bukus.judul', 'anggotas.nama', 'peminjamen.tanggal_pinjam')
            ->get();

        return response()->json($data);
    }

    public function apiAktif()
    {
        $data = Anggota::has('peminjaman')->get();

        return response()->json($data);
    }

    public function apiJumlah()
    {
        $data = Anggota::withCount('peminjaman')->get();

        return response()->json($data);
    }
}
