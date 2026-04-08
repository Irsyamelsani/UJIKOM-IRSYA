<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PeminjamanController;
use App\Http\Controllers\Api\BookController; // Penting: Jangan sampai ketinggalan!

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// --- ROUTE PUBLIC (TIDAK PERLU LOGIN) ---
// Route untuk melihat semua buku
Route::get('/books', [BookController::class, 'index']); 

// Route untuk pendaftaran user baru
Route::post('/register', [AuthController::class, 'register']); 

// Route untuk masuk/login
Route::post('/login', [AuthController::class, 'login']); 


// --- ROUTE TERPROTEKSI (WAJIB PAKAI BEARER TOKEN) ---
Route::middleware('auth:sanctum')->group(function () {
    
    // Fitur Peminjaman Buku
    Route::get('/peminjaman', [PeminjamanController::class, 'index']);      // Lihat Riwayat
    Route::post('/peminjaman', [PeminjamanController::class, 'store']);    // Proses Pinjam
    Route::put('/peminjaman/{id}', [PeminjamanController::class, 'update']); // Proses Balikin

    // Fitur User & Logout
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});