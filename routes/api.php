<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);
Route::post('/logout', [UserController::class, 'logout'])->middleware('auth:sanctum');


// category routes 
Route::middleware(['auth:sanctum'])
    ->prefix('categories')
    ->controller(CategoryController::class)
    ->group(function () {
        Route::middleware(['is_admin'])->group(function () {
            Route::get('/', 'index');
            Route::post('/', 'store');
            Route::patch('/{category}', 'update');
            Route::delete('/{category}', 'destroy');
        });
  
    });

// create routes group for middelware auth:sanctum and is_admin for product routes
Route::middleware(['auth:sanctum', 'is_admin'])
    ->prefix('products')
    ->controller(ProductController::class)
    ->group(function () {
        Route::get('/', 'index');
        Route::post('/', 'store');  
        Route::delete('/{product}', 'destroy');
    }
    );