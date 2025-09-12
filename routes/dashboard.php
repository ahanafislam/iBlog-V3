<?php

use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index']);

// Categories Routes
Route::middleware('can:admin-access')->group(function () {
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/create', [CategoryController::class, 'create']);
    Route::post('/categories/create', [CategoryController::class, 'store']);
});

// Posts Routes
$post = 'App\Models\Post';

Route::get('/posts', [PostController::class, 'index'])->middleware("can:viewAny,{$post}");
Route::get('/posts/create', [PostController::class, 'create'])->name('post.create')->middleware("can:create,{$post}");
Route::post('/posts/create', [PostController::class, 'store'])->middleware("can:create,{$post}");
Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->middleware('can:update,post');
Route::put('/posts/{post}', [PostController::class, 'update'])->middleware('can:update,post');
Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy')->middleware('can:delete,post');
