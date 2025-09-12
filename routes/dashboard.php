<?php

use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index']);

// Categories Routes
Route::prefix('categories')->middleware('can:admin-access')->group(function () {
    Route::get('/', [CategoryController::class, 'index']);
    Route::get('/create', [CategoryController::class, 'create']);
    Route::post('/create', [CategoryController::class, 'store']);
    Route::get('/{category}/edit', [CategoryController::class, 'edit']);
    Route::put('/{category}', [CategoryController::class, 'update']);
    Route::delete('/{category}', [CategoryController::class, 'destroy']);
});

// Posts Routes
$post = 'App\Models\Post';

Route::get('/posts', [PostController::class, 'index'])->middleware("can:viewAny,{$post}");
Route::get('/posts/create', [PostController::class, 'create'])->name('post.create')->middleware("can:create,{$post}");
Route::post('/posts/create', [PostController::class, 'store'])->middleware("can:create,{$post}");
Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->middleware('can:update,post');
Route::put('/posts/{post}', [PostController::class, 'update'])->middleware('can:update,post');
Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy')->middleware('can:delete,post');
