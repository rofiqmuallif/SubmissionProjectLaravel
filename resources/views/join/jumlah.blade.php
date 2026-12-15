{{-- resources/views/join/jumlah.blade.php --}}
@extends('layouts.app')
@section('judul', 'Jumlah Peminjaman per Anggota')
@section('isi')
<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Jumlah Peminjaman</th>
    </tr>
    @foreach ($data as $row)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $row->nama }}</td>
        <td>{{ $row->peminjaman_count }}</td>
    </tr>
    @endforeach
</table>
@endsection
