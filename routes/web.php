<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\ArticleContentImageController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/kategori/{slug}', [ArticleController::class, 'category'])->name('articles.category');
Route::post('/artikel/{article}/komentar', [ArticleController::class, 'storeComment'])
    ->middleware('throttle:5,1')
    ->name('comments.store');

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware(['guest', 'throttle:5,1']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Article Management
    Route::resource('articles', AdminArticleController::class)->except(['show'])->middleware('editor');
    Route::post('articles/content-images', [ArticleContentImageController::class, 'store'])
        ->middleware('editor')
        ->name('articles.content-images.store');

    // Category Management (Admin Only)
    Route::resource('categories', CategoryController::class)->except(['show'])->middleware('admin');

    // Comment Management
    Route::get('/comments', [CommentController::class, 'index'])->name('comments.index');
    Route::post('/comments/{comment}/approve', [CommentController::class, 'approve'])->name('comments.approve');
    Route::post('/comments/{comment}/reject', [CommentController::class, 'reject'])->name('comments.reject');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
});
