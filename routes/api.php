<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\ColorController;
use App\Http\Controllers\Api\StoreInfoController;
use App\Http\Controllers\Api\ProfileController;

// Public API Routes
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);

// Admin Authentication Routes
Route::post('/admin/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

// Protected Admin Routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/admin/logout', [AuthController::class, 'logout']);
    Route::get('/admin/me', [AuthController::class, 'me']);

    // Products CRUD
    Route::apiResource('admin/products', ProductController::class);

    // Categories CRUD
    Route::apiResource('admin/categories', CategoryController::class);

    // Brands CRUD
    Route::apiResource('admin/brands', BrandController::class);

    // Colors CRUD
    Route::apiResource('admin/colors', ColorController::class);

    // Store Info
    Route::get('/admin/store', [StoreInfoController::class, 'show']);
    Route::put('/admin/store', [StoreInfoController::class, 'update']);

    // Profile
    Route::get('/admin/profile', [ProfileController::class, 'show']);
    Route::put('/admin/profile', [ProfileController::class, 'updateProfile']);
    Route::put('/admin/password', [ProfileController::class, 'updatePassword']);
});









