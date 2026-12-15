{{-- resources/views/join/relasi.blade.php --}}
@extends('layouts.app')
@section('judul', 'Relasi Eloquent: Peminjaman Anggota dan Buku')
@section('isi')
<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Judul Buku</th>
        <th>Tanggal Pinjam</th>
    </tr>
    @foreach ($data as $row)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $row->anggota->nama }}</td>
        <td>{{ $row->buku->judul }}</td>
        <td>{{ $row->tanggal_pinjam }}</td>
    </tr>
    @endforeach
</table>
@endsection
