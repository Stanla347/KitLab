<?php
use App\Http\Controllers\ProfilController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\PinjamController;

// Beranda langsung menampilkan Katalog Kit
Route::get('/', [PinjamController::class, 'katalog']);
Route::get('/katalog', [PinjamController::class, 'katalog']);

// Jalur Autentikasi (Publik / Tamu)
Route::get('/login', [AuthController::class, 'formLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin']);
Route::get('/register', [AuthController::class, 'formRegister']);
Route::post('/register', [AuthController::class, 'prosesRegister']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth');

// Jalur Keranjang (Session), Checkout, Riwayat & Profil Pengguna (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::get('/keranjang', [PinjamController::class, 'lihatKeranjang']);
    Route::post('/keranjang/tambah/{alat_id}', [PinjamController::class, 'tambahKeranjang']);
    Route::delete('/keranjang/hapus/{alat_id}', [PinjamController::class, 'hapusKeranjang']);
    Route::post('/checkout', [PinjamController::class, 'checkout']);

    Route::get('/riwayat', [PinjamController::class, 'riwayatSaya']);

    // Fitur Pembaruan Profil (Berlaku untuk Admin & Mahasiswa)
    Route::get('/profil', [ProfilController::class, 'edit']);
    Route::put('/profil', [ProfilController::class, 'perbarui']);
});

// Jalur Khusus sisi Admin (Wajib Login + Role Admin)
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/alat', [AlatController::class, 'index']);
    Route::post('/alat', [AlatController::class, 'simpan']);
    Route::get('/alat/{id}/edit', [AlatController::class, 'edit']);
    Route::put('/alat/{id}', [AlatController::class, 'perbarui']);
    Route::delete('/alat/{id}', [AlatController::class, 'hapus']);

    // Pemantauan & Verifikasi Pengembalian Kit
    Route::get('/pinjam', [PinjamController::class, 'dataAdmin']);
    Route::put('/pinjam/{id}/kembalikan', [PinjamController::class, 'kembalikan']);
});