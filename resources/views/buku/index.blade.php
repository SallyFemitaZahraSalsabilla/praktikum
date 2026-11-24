<!DOCTYPE html>
<html>
    <head>
        <title>Data Buku</title>
    </head>
<body>
    <h2>Data Buku</h2>
    @if(session('success'))
    <p style="color: deeppink;">
        {{ session('success') }}
    </p>
    @endif
    <a href="{{ route('buku.create') }}">Tambah Data Buku</a>
    <br><br>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>No.</th>
            <th>Kode Buku</th>
            <th>Judul Buku</th>
            <th>Kategori</th>
            <th>Tanggal Dibuat</th>
        </tr>

        @foreach($buku as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->kode_buku }}</td>
            <td>{{ $item->judul_buku }}</td>
            <td>{{ $item->kategori }}</td>
            <td>{{ $item->created_at->format('d-m-Y H:i') }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
