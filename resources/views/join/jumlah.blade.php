
@extends('layouts.app')

@section('judul', 'Jumlah Pinjaman')

@section('isi')

<h3>Jumlah Peminjaman Setiap Anggota</h3>

<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Jumlah Pinjam</th>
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
