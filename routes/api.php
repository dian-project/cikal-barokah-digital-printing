<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\AdminController;

// Register dan Login
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Route yang membutuhkan Bearer Token
Route::middleware('api.token')->group(function () {

    Route::get('/user', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Akses khusus User
    Route::middleware('role:user')->group(function () {
        Route::get('/user/dashboard', function (Request $request) {
            return response()->json([
                'message' => 'Selamat datang di Dashboard User.',
                'user' => $request->user(),
            ]);
        });
    });

    // Akses khusus Administrator
    Route::middleware('role:admin')->group(function () {

        Route::get('/admin/dashboard', function (Request $request) {
            return response()->json([
                'message' => 'Selamat datang di Dashboard Administrator.',
                'admin' => $request->user(),
            ]);
        });

        // CRUD Data User
        Route::get('/admin/users', [UserController::class, 'index']);
        Route::post('/admin/users', [UserController::class, 'store']);
        Route::put('/admin/users/{id}', [UserController::class, 'update']);
        Route::delete('/admin/users/{id}', [UserController::class, 'destroy']);

        // CRUD Data Admin
        Route::get('/admin/admins', [AdminController::class, 'index']);
        Route::post('/admin/admins', [AdminController::class, 'store']);
        Route::put('/admin/admins/{id}', [AdminController::class, 'update']);
        Route::delete('/admin/admins/{id}', [AdminController::class, 'destroy']);
    });
});
