<?php

use App\Http\Controllers\ProductsController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\JurusanController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
return view('welcome');
});

Route::get('/halo', function () {
return 'Halo, selamat datang di Laravel 13!';
});

// Arrow function (lebih ringkas)
Route::get('/waktu', fn () => now()->format('d-m-Y H:i:s'));

// Parameter wajib
Route::get('/profil/{nama}', function (string $nama) {
return "Halo, {$nama}!";
});

// Parameter opsional (beri nilai default)
Route::get('/kategori/{nama?}', function (?string $nama = 'semua') {
return "Menampilkan kategori: {$nama}";
});

// Lebih dari satu parameter
Route::get('/kelas/{kode}/mahasiswa/{nim}', function (string $kode, string $nim) {

return "Kelas {$kode}, NIM {$nim}";
});

Route::get('/artikel/{id}', function (int $id) {
    return "Artikel nomor {$id}";
})->WhereNumber('id');

Route::get('/pengguna/{username}', function (string $username) {
    return "Pengguna: {$username}";
})->whereAlpha('username');

Route::get('/kode/{kode}', function (string $kode) {
    return "Kode: {$kode}";
})->where('kode', '[A-Z]{3}-[0-9]{2}');

Route::prefix('admin')->name('admin.')->group(function () {
Route::get('/dashboard', fn () => 'Dashboard Admin')
->name('dashboard'); 

Route::get('/pengaturan', fn () => 'Pengaturan Admin')
->name('pengaturan'); 
});

Route::redirect('/beranda', '/');

Route::fallback(function () {
return response('Halaman tidak ditemukan (kustom).', 404);
});

Route::get('/profil', [MahasiswaController::class, 'profil'])
    ->name('mahasiswa.profil');

Route::get('/mahasiswa/{nim}', [MahasiswaController::class, 'detail'])
    ->name('mahasiswa.detail');

Route::get('/mahasiswa', [MahasiswaController::class, 'daftar'])
    ->name('mahasiswa.daftar');

Route::get('/products', [ProductsController::class, 'index']);

Route::get ('/products/{id}', 
    function ($id) {
        return 'Produk #' . $id;
    });

Route::get('/products/{id}', [ProductsController::class, 'show']);

Route::get('/jurusan', [JurusanController::class, 'index']);

Route::get('/jurusan/{id}', [JurusanController::class, 'show']);