<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IphoneController;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (Bisa diakses Tanpa Login)
|--------------------------------------------------------------------------
*/

// 1. Auth (Login & Register WAJIB di luar middleware)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 2. Katalog Produk (Agar tamu/user belum login bisa lihat daftar HP)
Route::get('/iphones', [IphoneController::class, 'index']);
Route::get('/iphones/{id}', [IphoneController::class, 'show']);


/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (Harus Login / Punya Token)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // Auth User
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // CRUD Produk (Khusus Admin)
    Route::post('/iphones', [IphoneController::class, 'store']); // Tambah

    // Update (Support Upload Gambar via POST)
    Route::post('/iphones/{id}', [IphoneController::class, 'update']);
    Route::patch('/iphones/{id}', [IphoneController::class, 'update']);

    // Hapus
    Route::delete('/iphones/{id}', [IphoneController::class, 'destroy']);

    // Transaksi (Beli & Lihat History)
    Route::post('/orders', [OrderController::class, 'store']); // User Beli
    Route::get('/orders', [OrderController::class, 'index']);  // Admin Lihat Data
});
