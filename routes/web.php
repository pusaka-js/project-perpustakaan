<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/*Route::get('/', function () {
    return view('selamat');
});*/

Route::get('/hello', function () {
    return 'Hello World';
});

Route::get('/belajar', function () {
    echo '<h1>Hello World</h1>';
    echo '<p>Sedang belajar Laravel</p>';
});

Route::get('/mahasiswa/fasilkon/anto', function () {
    echo '<h2 style="text-align: center"><u>Welcome Anto</u></h2>';
});

Route::get('/mhs', function () {
    return view('contoh.home');
});

Route::get('/mhs/about', function () {
    return view('contoh.about');
});

/*Route::get('/mhs/show', function () {
    return view('contoh.tampil_data');
});*/

//use App\Http\Controllers\CobaController;

//Route::get('/mhs/show', [\App\Http\Controllers\CobaController::class,'index']);
//ini Route Mahasiswa
Route::get('/', [\App\Http\Controllers\MahasiswaController::class,'index']);
Route::get('/mhs/show', [\App\Http\Controllers\MahasiswaController::class,'create']);
Route::get('/mhs/tambah', [\App\Http\Controllers\MahasiswaController::class,'munculFormTambah']);
Route::get('/mhs/tambah/proses', [\App\Http\Controllers\MahasiswaController::class,'store']);
Route::get('/mhs/edit/{nim}', [App\Http\Controllers\MahasiswaController::class, 'edit']);
Route::get('/mhs/update/{nim}', [App\Http\Controllers\MahasiswaController::class, 'update']);
Route::get('/mhs/hapus/{nim}', [App\Http\Controllers\MahasiswaController::class, 'destroy']);

//Ini Route Prodi
Route::get('/prodi', [App\Http\Controllers\ProdiController::class, 'index']);
Route::post('/prodi/tambah', [App\Http\Controllers\ProdiController::class, 'store']);
Route::get('/edit/{kode_prodi}', [App\Http\Controllers\ProdiController::class, 'edit'])->name('edit-prodi');
Route::post('/prodi/edit-prodi', [App\Http\Controllers\ProdiController::class, 'update'])->name('edit-proses');
Route::delete('/delete/{kode_prodi}', [App\Http\Controllers\ProdiController::class, 'destroy'])->name('delete');

//Route Buku

Route::get('/buku', [App\Http\Controllers\BukuController::class, 'index']);
Route::post('/buku/tambah', [App\Http\Controllers\BukuController::class, 'store']);
Route::get('/buku/edit/{kode_buku}', [App\Http\Controllers\BukuController::class, 'edit']);
Route::post('/buku/edit-buku', [App\Http\Controllers\BukuController::class, 'update']);
Route::delete('/buku/delete/{kode_buku}', [App\Http\Controllers\BukuController::class, 'destroy']);
 

// Route Pengarang
Route::get('/pengarang', [App\Http\Controllers\PengarangController::class, 'index']);
Route::post('/pengarang/tambah', [App\Http\Controllers\PengarangController::class, 'store']);
Route::get('/pengarang/edit/{id}', [App\Http\Controllers\PengarangController::class, 'edit']);
Route::post('/pengarang/edit-pengarang', [App\Http\Controllers\PengarangController::class, 'update']);
Route::delete('/pengarang/delete/{id}', [App\Http\Controllers\PengarangController::class, 'destroy']);

//Peminjaman
Route::get('/peminjaman', [App\Http\Controllers\PeminjamanController::class, 'index']);
Route::post('/peminjaman/autocomplete',[App\Http\Controllers\PeminjamanController::class, 'aksiAutoComplete'])->name('peminjam.cari');
Route::post('/peminjaman/buku/autocomplete',[App\Http\Controllers\PeminjamanController::class, 'getDataBuku'])->name('peminjam.buku');
Route::get('/peminjaman/tambah',[App\Http\Controllers\PeminjamanController::class, 'store'])->name('peminjam.tambah');


// Route Pengembalian
Route::get('/pengembalian', [App\Http\Controllers\PengembalianController::class, 'index'])->name('pengembalian.index');
Route::post('/pengembalian/buku',
    [App\Http\Controllers\PengembalianController::class, 'getBukuPinjaman'])
    ->name('pengembalian.buku');

Route::post('/pengembalian/proses',
    [App\Http\Controllers\PengembalianController::class, 'store'])
    ->name('pengembalian.proses');

//info
Route::get('/info_peminjaman',[App\Http\Controllers\PeminjamanController::class, 'infoPeminjaman']);
