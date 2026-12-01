<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data Barang</title>
</head>


<body>
    <h1>Data Barang</h1>

    @if (session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    <a href="{{ route('barang.create') }}">Tambah Barang</a>



    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori Barang</th>
                <th>Status</th>
                <th>Tanggal Dibuat</th>
            </tr>
        </thead>


        <tbody>
            @foreach ($barangs as $barang)

                <tr>
                    <td>{{ $loop->iteration }}</td>


                    <td>{{ $barang->kode_barang }}</td>
                    <td>{{ $barang->nama_barang }}</td>
                    <td>{{ $barang->kategori_barang }}</td>


                    <td>
                        @if ($barang->status == 'Aktif')
                            <span style="color:green">{{ $barang->status }}</span>
                        @else
                            <span style="color:red">{{ $barang->status }}</span>
                        @endif
                    </td>


                    <td>{{ $barang->created_at }}</td>

                    
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>