<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PeminjamanController;

// API PENJUALAN
Route::get('/Apipenjualan', [PenjualanController::class, 'listData']);

// API PEMINJAMAN - INNER JOIN
Route::get('/peminjaman/inner', [PeminjamanController::class, 'innerJson']);

// API PEMINJAMAN - LEFT JOIN
Route::get('/peminjaman/left', [PeminjamanController::class, 'leftJson']);

// API PEMINJAMAN - RIGHT JOIN
Route::get('/peminjaman/right', [PeminjamanController::class, 'rightJson']);

// API PEMINJAMAN - ANGGOTA AKTIF
Route::get('/peminjaman/aktif', [PeminjamanController::class, 'aktifJson']);

// API PEMINJAMAN - JUMLAH PEMINJAMAN
Route::get('/peminjaman/jumlah', [PeminjamanController::class, 'jumlahJson']);
