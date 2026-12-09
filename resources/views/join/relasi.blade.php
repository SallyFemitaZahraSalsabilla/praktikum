
@extends('layouts.app')

@section('judul', 'Relasi Eloquent')

@section('isi')

<h3>Data Peminjaman Menggunakan Relasi Eloquent</h3>

<table>
    <tr>
        <th>No</th>
        <th>Anggota</th>
        <th>Buku</th>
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
