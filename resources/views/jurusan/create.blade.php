<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Jurusan</title>

    <style>
        .form-group {
            margin-bottom: 12px;
        }

        label {
            display: inline-block;
            width: 140px;
        }

        input, select, textarea {
            padding: 5px;
        }
    </style>
</head>
<body>

    <h1>Tambah Data Jurusan</h1>

    <form action="{{ route('jurusan.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Kode Jurusan</label>
            <input type="text" name="kode"
                value="{{ old('kode') }}">

            @error('kode')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Nama Jurusan</label>
            <input type="text" name="nama"
                value="{{ old('nama') }}">

            @error('nama')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Jenjang</label>
            <select name="jenjang">
                <option value="">-- Pilih Jenjang --</option>
                <option value="S1">S1</option>
                <option value="S2">S2</option>
                <option value="S3">S3</option>
            </select>

            @error('jenjang')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Akreditasi</label>
            <select name="akreditasi">
                <option value="">-- Pilih Akreditasi --</option>
                <option value="Unggul">Unggul</option>
                <option value="Terakreditasi">Terakreditasi</option>
            </select>

            @error('akreditasi')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <textarea name="keterangan" rows="4" cols="30">{{ old('keterangan') }}</textarea>

            @error('keterangan')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Simpan</button>

        <a href="{{ route('jurusan.index') }}">Batal</a>

    </form>

</body>
</html>
