<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Mahasiswa</title>
</head>
<body>
    <h1>Detail Mahasiswa</h1>

    <p>Nama: {{ $data['nama'] }}</p>
    <p>NIM: {{ $data['nim'] }}</p>
    <p>IPK: {{ $data['ipk'] }}</p>

    <a href="{{ route('mahasiswa.daftar') }}">
        Kembali ke Daftar
    </a>
</body>
</html>
