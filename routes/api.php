<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Import Controller dari folder "App\Http\Controllers\Api"
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MovieController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\RatingController; 

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::apiResource('movies', MovieController::class);

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (Bisa diakses TANPA Token/Login)
|--------------------------------------------------------------------------
*/

// 1. Authentication (Daftar & Masuk)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 2. Movies (Hanya lihat data)
Route::get('/movies', [MovieController::class, 'index']);
Route::get('/movies/{id}', [MovieController::class, 'show']);

// 3. Categories (Hanya lihat data)
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);


/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (WAJIB Pakai Token "Bearer <token>" di Header)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // 1. Auth (Keluar)
    Route::post('/logout', [AuthController::class, 'logout']);

    // 2. Movies (Admin: Tambah, Edit, Hapus)
    // Catatan: Untuk Upload File dengan Method PUT di Postman kadang tricky,
    // gunakan POST dengan "_method" = "PUT" jika form-data bermasalah.
    Route::post('/movies', [MovieController::class, 'store']);
    Route::post('/movies/{id}', [MovieController::class, 'update']); // Pakai POST agar aman buat upload file (Multipart)
    Route::delete('/movies/{id}', [MovieController::class, 'destroy']);

    // 3. Categories (Admin: Tambah, Edit, Hapus)
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::put('/categories/{id}', [CategoryController::class, 'update']);
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

    // 4. Ratings (User Memberi Nilai)
    Route::post('/ratings', [RatingController::class, 'store']);       // Beri Rating Baru
    Route::patch('/ratings/{id}', [RatingController::class, 'update']); // Ubah Rating (Pakai Patch karena cuma ganti angka)

    // Cek User yang sedang login (Opsional, buat debug di Postman)
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
});