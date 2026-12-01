<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Jurusan</title>

    <style>
        .form-group {
            margin-bottom: 12px;
        }

        label {
            display: inline-block;
            width: 140px;
        }
    </style>
</head>
<body>
    <h1>Ubah Data Jurusan</h1>

    <form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Kode Jurusan</label>
            <input type="text" name="kode"
                value="{{ old('kode', $jurusan->kode) }}">

            @error('kode')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Nama Jurusan</label>
            <input type="text" name="nama"
                value="{{ old('nama', $jurusan->nama) }}">

            @error('nama')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Simpan Perubahan</button>

        <a href="{{ route('jurusan.index') }}">Batal</a>
    </form>
</body>
</html>