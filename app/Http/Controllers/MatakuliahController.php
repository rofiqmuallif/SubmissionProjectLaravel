<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function index(): View
    {
        $matakuliah = Matakuliah::all();

        return view('matakuliah.index', compact('matakuliah'));
    }

    public function create(): View
    {
        return view('matakuliah.create');
    }

    public function show(Matakuliah $matakuliah): View
    {
        return view('matakuliah.show', compact('matakuliah'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_matakuliah' => ['required', 'string', 'max:20', 'unique:matakuliah,kode_matakuliah'],
            'nama_matakuliah' => ['required', 'string', 'max:100'],
            'sks' => ['required', 'integer', 'min:1', 'max:6'],
        ]);

        Matakuliah::create($validated);

        return redirect()->route('matakuliah.index')
            ->with('success', 'Data matakuliah berhasil ditambahkan.');
    }
}
