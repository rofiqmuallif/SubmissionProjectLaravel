<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8"> 
    <title>Tambah Jurusan</title> 
</head> 
<body> 
    <h1>Tambah Data Jurusan</h1> 

    <form action="{{ route('jurusan.store') }}" method="POST"> 
        @csrf 

        <div> 
            <label>Kode Jurusan</label> 
            <input type="text" name="kode" 
                value="{{ old('kode') }}"> 
            @error('kode') 
                <p style="color:red">{{ $message }}</p> 
            @enderror 
        </div> 
        <div> 
            <label>Nama Jurusan</label> 
            <input type="text" name="nama" 
                value="{{ old('nama') }}"> 
            @error('nama') 
                <p style="color:red">{{ $message }}</p> 
            @enderror 
        </div> 
        <div> 
            <label>Jenjang</label> 
            <select name="jenjang"> 
                <option value="">-- Pilih Jenjang --</option> 
                <option value="S1" {{ old('jenjang') == 'S1' ? 'selected' : '' }}>S1</option> 
                <option value="S2" {{ old('jenjang') == 'S2' ? 'selected' : '' }}>S2</option> 
                <option value="S3" {{ old('jenjang') == 'S3' ? 'selected' : '' }}>S3</option> 
            </select> 
            @error('jenjang') 
                <p style="color:red">{{ $message }}</p> 
            @enderror
        </div>
        <div> 
            <label>Akreditasi</label> 
            <select name="akreditasi"> 
                <option value="">-- Pilih Akreditasi --</option> 
                <option value="Unggul" {{ old('akreditasi') == 'Unggul' ? 'selected' : '' }}>Unggul</option> 
                <option value="Baik Sekali" {{ old('akreditasi') == 'Baik Sekali' ? 'selected' : '' }}>Baik Sekali</option> 
                <option value="Baik" {{ old('akreditasi') == 'Baik' ? 'selected' : '' }}>Baik</option> 
            </select> 
            @error('akreditasi') 
                <p style="color:red">{{ $message }}</p> 
            @enderror
        </div>
        <div> 
            <label>Keterangan</label> 
            <textarea name="keterangan">{{ old('keterangan') }}</textarea> 
            @error('keterangan') 
                <p style="color:red">{{ $message }}</p> 
            @enderror
        </div>

        <button type="submit">Simpan</button> 
        <a href="{{ route('jurusan.index') }}">Kembali</a> 
    </form>


</body> 
</html> 
