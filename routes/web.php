<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PeminjamanController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
})->name('home');

Route::resource('buku', BukuController::class);
Route::resource('mahasiswa', MahasiswaController::class);
Route::resource('peminjaman', PeminjamanController::class);

// Route untuk pengembalian buku
Route::get('peminjaman/{id}/return', [PeminjamanController::class, 'returnBook'])->name('peminjaman.return');