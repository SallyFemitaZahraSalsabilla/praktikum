
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Jurusan</title>
</head>
<body>
    <h1>Detail Data Jurusan</h1>

    <p><strong>Kode Jurusan:</strong> {{ $jurusan->kode }}</p>

    <p><strong>Nama Jurusan:</strong> {{ $jurusan->nama }}</p>

    <p><strong>Dibuat:</strong>
        {{ $jurusan->created_at->format('d-m-Y H:i') }}
    </p>

    <a href="{{ route('jurusan.index') }}">Kembali</a>
</body>
</html>
