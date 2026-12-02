<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\BukuController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/halo', function () {
    return 'Halo, selamat datang di Laravel 13!';
});

Route::get('/waktu', fn () => now()->format('d-m-Y H:i:s'));

// Parameter wajib
Route::get('/profil/{satria}', function (string $satria) {
    return "Halo, {$satria}!";
});

// Parameter opsional dengan nilai default
Route::get('/kategori/{satria?}', function (?string $satria = 'semua') {
    return "Menampilkan kategori: {$satria}";
});

// Lebih dari satu parameter
Route::get('/kelas/{TIC}/mahasiswa/242520123', function (string $TIC) {
    return "Kelas {$TIC}, NIM 242520123";
});

Route::get('/artikel/{id}', function (int $id) {
    return "Artikel nomor {$id}";
})->whereNumber('id');

Route::get('/pengguna/{username}', function (string $username) {
    return "Pengguna: {$username}";
})->whereAlpha('username');

Route::get('/kode/{kode}', function (string $kode) {
    return "Kode: {$kode}";
})->where('kode', '[A-Z]{3}[0-9]{2}');

Route::view('/tentang', 'tentang')->name('tentang');

Route::get('/kontak', function () {
    return view('kontak', ['email' => 'info@kampus.ac.id']);
})->name('kontak');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn () => 'Dashboard Admin')->name('dashboard');
    Route::get('/pengaturan', fn () => 'Pengaturan Admin')->name('pengaturan');
});

Route::redirect('/beranda', '/');

Route::fallback(function () {
    return response('Halaman tidak ditemukan (kustom).', 404);
});

// Controller Produk
Route::get('/produk', [ProdukController::class, 'index'])
    ->name('produk.index');

Route::get('/produk/{id}', [ProdukController::class, 'show'])
    ->name('produk.show');

// Controller Jurusan
Route::get('/jurusan', [JurusanController::class, 'index'])
    ->name('jurusan.index');

// Menampilkan form tambah jurusan
Route::get('/jurusan/create', [JurusanController::class, 'create'])
    ->name('jurusan.create');

// Menyimpan data jurusan
Route::post('/jurusan', [JurusanController::class, 'store'])
    ->name('jurusan.store');

// Menampilkan form edit jurusan
Route::get('/jurusan/{id}/edit', [JurusanController::class, 'edit'])
    ->name('jurusan.edit');

// Memproses update data jurusan
Route::put('/jurusan/{id}', [JurusanController::class, 'update'])
    ->name('jurusan.update');

// Menampilkan detail jurusan
Route::get('/jurusan/{id}', [JurusanController::class, 'show'])
    ->name('jurusan.show');

// Controller Matakuliah
Route::get('/matakuliah', [MatakuliahController::class, 'index'])
    ->name('matakuliah.index');

Route::get('/matakuliah/create', [MatakuliahController::class, 'create'])
    ->name('matakuliah.create');

Route::post('/matakuliah', [MatakuliahController::class, 'store'])
    ->name('matakuliah.store');

Route::get('/matakuliah/{id}', [MatakuliahController::class, 'show'])
    ->name('matakuliah.show');

// Route Pengelolaan Data Buku
Route::get('/buku', [BukuController::class, 'index']);

Route::get('/buku/create', [BukuController::class, 'create']);

Route::post('/buku', [BukuController::class, 'store']);
