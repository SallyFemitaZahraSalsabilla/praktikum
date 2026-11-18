<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Mata Kuliah</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }
        .container {
            background: white;
            padding: 25px;
            max-width: 700px;
            margin: auto;
            border-radius: 10px;
        }
        h2 {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        td:first-child {
            font-weight: bold;
            width: 40%;
        }
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background: #64748b;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>
<div class="container">
    <h2>Detail Mata Kuliah</h2>
    <table>
        <tr>
            <td>Kode Mata Kuliah</td>
            <td>{{ $matakuliah->kode_matakuliah }}</td>
        </tr>
        <tr>
            <td>Nama Mata Kuliah</td>
            <td>{{ $matakuliah->nama_matakuliah }}</td>
        </tr>
        <tr>
            <td>Jumlah SKS</td>
            <td>{{ $matakuliah->sks }}</td>
        </tr>
        <tr>
            <td>Tanggal Dibuat (created_at)</td>
            <td>
                {{ $matakuliah->created_at->format('d-m-Y H:i:s') }}
            </td>
        </tr>
        <tr>
            <td>Tanggal Diperbarui (updated_at)</td>
            <td>
                {{ $matakuliah->updated_at->format('d-m-Y H:i:s') }}
            </td>
        </tr>
    </table>

    <a href="{{ route('matakuliah.index') }}" class="btn">
        Kembali ke Daftar
    </a>
</div>
</body>
</html>