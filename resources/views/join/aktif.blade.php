@extends('layouts.app')

@section('judul', 'Anggota Aktif')

@section('isi')

<h3>Daftar Anggota yang Pernah Meminjam</h3>

<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
    </tr>

    @foreach ($data as $row)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $row->nama }}</td>
    </tr>
    @endforeach

</table>

@endsection
