<?php

namespace App\Http\Controllers;

class MahasiswaController extends Controller
{
    public function profil()
    {
        $nama = 'Sally Femita Zahra Salsabila';
        $nim = '242520127';
        $prodi = 'Teknologi Informasi';

        return view('mahasiswa.profil', compact(
            'nama', 'nim', 'prodi'
        ));
    }

    public function daftar()
    {
        $mahasiswa = [
            ['nama' => 'Andi', 'nim' => '24001', 'ipk' => 3.80],
            ['nama' => 'Budi', 'nim' => '24002', 'ipk' => 3.20],
            ['nama' => 'Azzra', 'nim' => '242520129', 'ipk' => 3.60],
            ['nama' => 'Farah', 'nim' => '242520130', 'ipk' => 2.80],
            ['nama' => 'Ichi', 'nim' => '242520131', 'ipk' => 1.90],
        ];

        return view('mahasiswa.daftar', compact('mahasiswa'));
    }
}
