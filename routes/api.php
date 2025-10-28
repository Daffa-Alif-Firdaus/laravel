<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Impor Controller Anda
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\AuthController; // <-- Tambahkan AuthController

/*
|--------------------------------------------------------------------------
| Rute Autentikasi (Register & Login)
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

/*
|--------------------------------------------------------------------------
| Rute PUBLIK (Bisa diakses siapa saja)
|--------------------------------------------------------------------------
| Read All dan Show pada Author dan Genre.
*/
// Author Routes
Route::get('/authors', [AuthorController::class, 'index']);
Route::get('/authors/{author}', [AuthorController::class, 'show']);

// Genre Routes
Route::get('/genres', [GenreController::class, 'index']);
Route::get('/genres/{genre}', [GenreController::class, 'show']);


/*
|--------------------------------------------------------------------------
| Rute KHUSUS (Perlu Login & Admin)
|--------------------------------------------------------------------------
| Create, Update, dan Destroy hanya dapat diakses oleh admin.
*/
// Kita gunakan Route::group() untuk memberi "Satpam" pada banyak rute sekaligus
Route::middleware(['auth:sanctum', 'is.admin'])->group(function () {

    // Author Routes (Admin Only)
    Route::post('/authors', [AuthorController::class, 'store']);
    Route::put('/authors/{author}', [AuthorController::class, 'update']);
    Route::patch('/authors/{author}', [AuthorController::class, 'update']); // Sering dipakai juga
    Route::delete('/authors/{author}', [AuthorController::class, 'destroy']);

    // Genre Routes (Admin Only)
    Route::post('/genres', [GenreController::class, 'store']);
    Route::put('/genres/{genre}', [GenreController::class, 'update']);
    Route::patch('/genres/{genre}', [GenreController::class, 'update']);
    Route::delete('/genres/{genre}', [GenreController::class, 'destroy']);
});

/*
|--------------------------------------------------------------------------
| Rute User (Perlu Login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

    // Rute user (Contoh)
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});