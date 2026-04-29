<?php

use Plugins\Blog\Http\Controllers\Admin\ArticleController as AdminArticleController;
use Plugins\Blog\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use Plugins\Blog\Http\Controllers\Admin\TagController as AdminTagController;
use Plugins\Blog\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;

// ---------------------------------------------------------------------------
// Public articles — guest-accessible, policy gates premium content
// ---------------------------------------------------------------------------
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');

// ---------------------------------------------------------------------------
// Admin articles, categories, and tags — authors + admins only
// ---------------------------------------------------------------------------
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:author,admin'])->group(function () {

    // Articles CRUD
    Route::get('/articles', [AdminArticleController::class, 'index'])->name('articles.index');
    Route::get('/articles/create', [AdminArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles', [AdminArticleController::class, 'store'])->name('articles.store');
    Route::get('/articles/{article}/edit', [AdminArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/articles/{article}', [AdminArticleController::class, 'update'])->name('articles.update');
    Route::delete('/articles/{article}', [AdminArticleController::class, 'destroy'])
        ->name('articles.destroy');

    // Categories management
    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])
        ->name('categories.destroy');

    // Tags management
    Route::get('/tags', [AdminTagController::class, 'index'])->name('tags.index');
    Route::post('/tags', [AdminTagController::class, 'store'])->name('tags.store');
    Route::delete('/tags/{tag}', [AdminTagController::class, 'destroy'])->name('tags.destroy');
});
