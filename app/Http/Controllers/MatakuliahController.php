<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MatakuliahController extends Controller
{
    // Menampilkan seluruh data mata kuliah
    public function index()
    {
        $matakuliah = Matakuliah::all();

        return view('matakuliah.index', compact('matakuliah'));
    }

    // Menampilkan form tambah data
    public function create()
    {
        return view('matakuliah.create');
    }

    // Proses validasi dan menyimpan data
    public function store(Request $request)
    {
        $validated = $request->validate([

            'kode_matakuliah' => [
                'required','string','max:20',
                Rule::unique('matakuliah', 'kode_matakuliah'),
            ],

            'nama_matakuliah' => [
                'required', 'string', 'max:100',
            ],

            'sks' => [
                'required', 'integer', 'between:1,6',
            ],

        ], [

            'kode_matakuliah.required' =>
                'Kode mata kuliah wajib diisi.',

            'kode_matakuliah.unique' =>
                'Kode mata kuliah sudah digunakan.',

            'nama_matakuliah.required' =>
                'Nama mata kuliah wajib diisi.',

            'sks.required' =>
                'Jumlah SKS wajib diisi.',

            'sks.integer' =>
                'Jumlah SKS harus berupa angka.',

            'sks.between' =>
                'Jumlah SKS harus antara 1 sampai 6.',

        ]);

         Matakuliah::create($validated);

        return redirect()
            ->route('matakuliah.index')
            ->with('success', 'Data mata kuliah berhasil disimpan.');
    }
    
    public function show(string $id)
    {
        $matakuliah = Matakuliah::findOrFail($id);

        return view('matakuliah.show', compact('matakuliah'));
    }
}
