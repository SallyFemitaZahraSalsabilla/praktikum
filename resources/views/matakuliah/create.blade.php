<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Mata Kuliah</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            background: white;
            padding: 25px;
            width: 450px;
            margin: auto;
            border-radius: 10px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 8px;
            box-sizing: border-box;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        button {
            margin-top: 20px;
            padding: 10px 20px;
            background: green;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error {
            color: red;
        }

        .success {
            color: green;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Form Tambah Mata Kuliah</h2>

    @if(session('success'))
        <p class="success">
            {{ session('success') }}
        </p>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif
    <form action="{{ route('matakuliah.store') }}" method="POST">
        @csrf
        <label>Kode Mata Kuliah</label>
        <input type="text"
               name="kode_matakuliah"
               value="{{ old('kode_matakuliah') }}"
               required>

        <label>Nama Mata Kuliah</label>
        <input type="text"
               name="nama_matakuliah"
               value="{{ old('nama_matakuliah') }}"
               required>

        <label>Jumlah SKS</label>
        <select name="sks" required>

            <option value="">-- Pilih SKS --</option>

            @for($i = 1; $i <= 6; $i++)
                <option value="{{ $i }}"
                    {{ old('sks') == $i ? 'selected' : '' }}>
                    {{ $i }} SKS
                </option>
            @endfor
        </select>
        <button type="submit">Simpan Data</button>
    </form>
</div>
</body>
</html>