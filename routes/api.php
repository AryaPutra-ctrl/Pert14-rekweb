<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;

// Route publik (tanpa token) untuk mengecek bahwa API berjalan
Route::get('/check', function () {
    return response()->json(['message' => 'API route works']);
});

// Pertemuan 12: semua route /products wajib memakai Bearer Token (middleware api.token)
Route::middleware('api.token')->group(function () {
    Route::get('/products', [ProductController::class, 'index']);
    Route::get('/products/{id}', [ProductController::class, 'show']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::put('/products/{id}', [ProductController::class, 'update']);
    Route::patch('/products/{id}', [ProductController::class, 'update']);
    // {id?} opsional: kalau ID lupa diisi, balasannya JSON rapi (bukan error 405)
    Route::delete('/products/{id?}', [ProductController::class, 'destroy']);
});
