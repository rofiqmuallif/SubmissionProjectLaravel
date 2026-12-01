<!DOCTYPE html>


<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Data Barang</title>
</head>

<body>
    <h1>Tambah Data Barang</h1>

    <form action="{{ route('barang.store') }}" method="POST">

        @csrf

        <div>
            <label for="kode_barang">Kode Barang</label>

            <input
                id="kode_barang"
                type="text"
                name="kode_barang"


                value="{{ old('kode_barang') }}"
                placeholder="Contoh: BRG-001"
                required
            >


            @error('kode_barang')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="nama_barang">Nama Barang</label>
            <input
                id="nama_barang"
                type="text"
                name="nama_barang"
                value="{{ old('nama_barang') }}"
                required
            >


            @error('nama_barang')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>


        <div>
            <label for="kategori_barang">Kategori Barang</label>

            <select id="kategori_barang" name="kategori_barang" required>

                <option value=""-- Pilih Kategori --/option>
                <option value="Elektronik" {{ old('kategori_barang') == 'Elektronik' ? 'selected' : '' }}>Elektronik</option>
                <option value="Alat Tulis" {{ old('kategori_barang') == 'Alat Tulis' ? 'selected' : '' }}>Alat Tulis</option>
                <option value="Perabot" {{ old('kategori_barang') == 'Perabot' ? 'selected' : '' }}>Perabot</option>
                <option value="Pakaian" {{ old('kategori_barang') == 'Pakaian' ? 'selected' : '' }}>Pakaian</option>
                <option value="Lainnya" {{ old('kategori_barang') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>


            @error('kategori_barang')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="status">Status</label>


            <select id="status" name="status" required>
                <option value=""-- Pilih Status --/option>
                <option value="Aktif" {{ old('status') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="Tidak Aktif" {{ old('status') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>

            
            @error('status')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Simpan</button>
        <a href="{{ route('barang.index') }}">Kembali</a>
    </form>
</body>
</html>