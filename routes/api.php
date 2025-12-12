<?php

use App\Http\Controllers\Api\NewsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CommentController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Routes untuk REST API Portal Berita.
| Semua route di bawah /api
|
*/

// Auth routes (public)
Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

// Route yang butuh autentikasi Passport
Route::middleware('auth:api')->group(function () {

    // Auth
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'me']);
    
    // Berita
    Route::get('berita', [NewsController::class, 'index']);          // List semua berita
    Route::get('berita/{id}', [NewsController::class, 'show']);      // Detail berita
    Route::post('berita', [NewsController::class, 'store']);         // Tambah berita

    // Komentar
    Route::get('berita/{id}/comments', [CommentController::class, 'index']);  // List komentar berita
    Route::post('berita/{id}/comments', [CommentController::class, 'store']); // Tambah komentar berita
});
