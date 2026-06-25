<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\MahasantriController;
use App\Http\Controllers\InventarisController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =========================
// AUTH
// =========================
Auth::routes();

// =========================
// HALAMAN UMUM
// =========================
Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');

// =========================
// TUGAS 03 LARAVEL
// =========================
Route::get('/profil', [ProfilController::class, 'index']);
Route::get('/produk', [ProdukController::class, 'index']);
Route::get('/mahasiswa', [MahasiswaController::class, 'index']);

// =========================
// TUGAS 05 LARAVEL - ABOUT ADMINLTE
// =========================
Route::get('/aboutus', [AboutController::class, 'index']);

// =========================
// TUGAS 06 & 07 LARAVEL - MAHASANTRI
// =========================
Route::get('/mahasantri', [MahasantriController::class, 'index'])->name('mahasantri.index');
Route::get('/mahasantri/create', [MahasantriController::class, 'create'])->name('mahasantri.create');
Route::post('/mahasantri', [MahasantriController::class, 'store'])->name('mahasantri.store');

// =========================
// TUGAS 09 LARAVEL - DATABASE INVENTARIS SEDERHANA
// =========================
Route::get('/inventaris', [InventarisController::class, 'index']);
Route::get('/inventaris/kategori', [InventarisController::class, 'kategori']);
Route::get('/inventaris/satuan', [InventarisController::class, 'satuan']);
Route::get('/inventaris/lokasi', [InventarisController::class, 'lokasi']);

// =========================
// PRAKTIKUM / CONTOH
// =========================
Route::get('/hello', function () {
    return "Hello Bay";
});

Route::get('/pegawai/{nama}/{divisi}', function ($nama, $divisi) {
    return 'Nama Pegawai : ' . $nama . '<br/>Departemen : ' . $divisi;
});

Route::get('/kabar', function () {
    return view('p3.kondisi');
});

Route::get('/nilai2', function () {
    return view('p4.nilai2');
});

Route::get('/framework', function () {
    return view('p4.index');
});

// =========================
// ROUTE CONTROLLER LAIN
// =========================
Route::get('/santri', [SantriController::class, 'dataSantri']);
Route::get('/Pegawai', [PegawaiController::class, 'index']);

// =========================
// ROUTE USER (HANYA MANAJER)
// =========================
Route::middleware(['auth', 'role:manajer'])->group(function () {
    Route::get('/user', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
});

// =========================
// ROUTE BARANG DENGAN ROLE
// =========================

// manajer + staf
Route::middleware(['auth', 'role:manajer,staf'])->group(function () {
    // daftar barang
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');

    // tambah barang
    Route::get('/barang/create', [BarangController::class, 'create'])->name('barang.create');
    Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');

    // edit barang
    Route::get('/barang/{id}/edit', [BarangController::class, 'edit'])->name('barang.edit');
    Route::put('/barang/{id}', [BarangController::class, 'update'])->name('barang.update');

    // hapus barang -> tetap boleh sesuai code awal kamu
    Route::delete('/barang/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');
});

// hanya manajer -> DETAIL SAJA
Route::middleware(['auth', 'role:manajer'])->group(function () {
    Route::get('/barang/{id}', [BarangController::class, 'show'])->name('barang.show');
});

// =========================
// ROUTE BUKU DENGAN ROLE
// =========================

// manajer + staf
Route::middleware(['auth', 'role:manajer,staf'])->group(function () {
    // daftar buku
    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');

    // tambah buku
    Route::get('/buku/create', [BukuController::class, 'create'])->name('buku.create');
    Route::post('/buku', [BukuController::class, 'store'])->name('buku.store');

    // edit buku
    Route::get('/buku/{id}/edit', [BukuController::class, 'edit'])->name('buku.edit');
    Route::put('/buku/{id}', [BukuController::class, 'update'])->name('buku.update');
});

// hanya manajer
Route::middleware(['auth', 'role:manajer'])->group(function () {
    // detail buku
    Route::get('/buku/{id}', [BukuController::class, 'show'])->name('buku.show');

    // hapus buku
    Route::delete('/buku/{id}', [BukuController::class, 'destroy'])->name('buku.destroy');
});