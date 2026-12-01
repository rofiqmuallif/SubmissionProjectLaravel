<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class JurusanController extends Controller
{
    public function index(): View
    {
        $jurusans = Jurusan::all();

        return view('jurusan.index', compact('jurusans'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:20|unique:jurusans,kode',
            'nama' => 'required|string|max:100',
            'jenjang' => 'required|in:S1,S2,S3',
            'akreditasi' => 'required|in:Unggul,Baik Sekali,Baik',
            'keterangan' => 'nullable|string|max:5000',
        ]);

        Jurusan::create([
            'kode' => $request->input('kode'),
            'nama' => $request->input('nama'),
            'jenjang' => $request->input('jenjang'),
            'akreditasi' => $request->input('akreditasi'),
            'keterangan' => $request->input('keterangan'),
        ]);

        return redirect()->route('jurusan.index')
            ->with('success', 'Data jurusan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $jurusan = Jurusan::findOrFail($id);

        return view('jurusan.edit',
            compact('jurusan'));
    }

    public function update(Request $request, $id)
    {
        $jurusan = Jurusan::findOrFail($id);
        $validated = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:20',
                Rule::unique('jurusans', 'kode')->ignore($jurusan),
            ],
            'nama' => ['required', 'string', 'max:100'],
            'jenjang' => ['required', Rule::in(['S1', 'S2', 'S3'])],
            'akreditasi' => ['required', Rule::in(['Unggul', 'Baik Sekali', 'Baik'])],
            'keterangan' => ['nullable', 'string', 'max:5000'],
        ]);

        $jurusan->update($validated);

        return redirect()->route('jurusan.index')
            ->with('success', 'Data jurusan berhasil diubah.');
    }
}
