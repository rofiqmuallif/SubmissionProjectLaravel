<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Barang</title>
</head>
<body>
    <h1>Detail Barang</h1>
    
    <p><strong>Kode Barang:</strong> {{ $barang->kode_barang }}</p>
    <p><strong>Nama Barang:</strong> {{ $barang->nama_barang }}</p>
    <p><strong>Kategori Barang:</strong> {{ $barang->kategori_barang }}</p>
    <p>
        <strong>Status:</strong> 
        @if ($barang->status == 'Aktif')
            <span style="color:green">{{ $barang->status }}</span>
        @else
            <span style="color:red">{{ $barang->status }}</span>
        @endif
    </p>
    <p><strong>Tanggal Dibuat:</strong> {{ $barang->created_at }}</p>
    
    <br>
    <a href="/barang">← Kembali ke Daftar Barang</a>
</body>
</html>