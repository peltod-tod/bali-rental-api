<?php
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\KendaraanController;
use App\Http\Controllers\Api\RentalController;
use App\Http\Controllers\Api\ProfilController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DokumenController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\FavoriteController;
// PUBLIC ROUTES
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/kendaraan', [KendaraanController::class, 'index']);
Route::get('/kendaraan/{id}', [KendaraanController::class, 'show']);
// PROTECTED ROUTES
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profil', [ProfilController::class, 'show']);
    Route::put('/profil', [ProfilController::class, 'update']);
    Route::post('/profil/foto', [ProfilController::class, 'updateFoto']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    Route::get('/rental', [RentalController::class, 'index']);
    Route::post('/rental', [RentalController::class, 'store']);
    Route::post('/dokumen', [DokumenController::class, 'store']);
    Route::get('/favorites', [FavoriteController::class, 'index']);
    Route::post('/favorites/toggle', [FavoriteController::class, 'toggle']);
    Route::get('/favorites/check/{kendaraan_id}', [FavoriteController::class, 'check']);
    // ADMIN ROUTES
Route::middleware('admin')->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index']);
    Route::get('/admin/kendaraan', [KendaraanController::class, 'adminIndex']);
    Route::post('/admin/kendaraan', [KendaraanController::class, 'store']);
    Route::put('/admin/kendaraan/{id}', [KendaraanController::class, 'update']);
    Route::delete('/admin/kendaraan/{id}', [KendaraanController::class, 'destroy']);
    Route::get('/admin/rental', [RentalController::class, 'adminIndex']);
    Route::put('/admin/rental/{id}', [RentalController::class, 'adminUpdate']);
    Route::get('/admin/users', [UserController::class, 'index']);
    Route::get('/admin/users/{id}', [UserController::class, 'show']);
    Route::get('/admin/dokumen', [DokumenController::class, 'index']);
    Route::put('/admin/dokumen/{id}', [DokumenController::class, 'update']);
    });
});
