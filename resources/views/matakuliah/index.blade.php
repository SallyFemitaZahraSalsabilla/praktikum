<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mata Kuliah</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }
        .container {
            background: white;
            padding: 25px;
            max-width: 1000px;
            margin: auto;
            border-radius: 10px;
        }
        h2 {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background: #e8eef7;
        }
        .btn {
            display: inline-block;
            padding: 9px 15px;
            background: green;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        .btn-detail {
            background: #2563eb;
            padding: 6px 12px;
        }
        .empty {
            text-align: center;
        }
    </style>
</head>

<body>
<div class="container">
    <h2>Data Mata Kuliah</h2>
    <a href="{{ route('matakuliah.create') }}" class="btn">
        + Tambah Mata Kuliah
    </a>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Nomor</th>
                <th>Kode Mata Kuliah</th>
                <th>Nama Mata Kuliah</th>
                <th>SKS</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($matakuliah as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->kode_matakuliah }}</td>
                    <td>{{ $item->nama_matakuliah }}</td>
                    <td>{{ $item->sks }}</td>
                    <td>
                        <a href="{{ route('matakuliah.show', $item->id) }}"
                           class="btn btn-detail">
                            Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="empty">
                        Belum ada data mata kuliah.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>