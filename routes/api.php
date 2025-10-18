<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\AuthorController;

Route::get('/', function () {
    return response()->json([
        'message' => 'Welcome to the Laravel API!',
        'version' => app()->version()
    ]);
});

// ✅ Gunakan apiResource agar CRUD otomatis terdaftar
Route::apiResource('genres', GenreController::class);
Route::apiResource('authors', AuthorController::class);
