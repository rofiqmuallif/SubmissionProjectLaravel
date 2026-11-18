<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mata Kuliah</title>
</head>
<body>
    <h1>Tambah Mata Kuliah</h1>

    <form action="{{ route('matakuliah.store') }}" method="POST">
        @csrf

        <div>
            <label for="kode_matakuliah">Kode Mata Kuliah</label>
            <input
                id="kode_matakuliah"
                type="text"
                name="kode_matakuliah"
                value="{{ old('kode_matakuliah') }}"
                required
            >
            @error('kode_matakuliah')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="nama_matakuliah">Nama Mata Kuliah</label>
            <input
                id="nama_matakuliah"
                type="text"
                name="nama_matakuliah"
                value="{{ old('nama_matakuliah') }}"
                required
            >
            @error('nama_matakuliah')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="sks">Jumlah SKS</label>
            <input
                id="sks"
                type="number"
                name="sks"
                value="{{ old('sks') }}"
                min="1"
                max="6"
                step="1"
                required
            >
            @error('sks')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Simpan</button>
        <a href="{{ route('matakuliah.index') }}">Kembali</a>
    </form>
</body>
</html>
