<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;
use Plugins\Blog\Enums\ArticleStatus;
use Plugins\Blog\Models\Article;

Route::get('/', function () {
    $latestArticles = Article::with('author')
        ->where('status', ArticleStatus::Published)
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->orderByDesc('published_at')
        ->limit(3)
        ->get();

    return view('welcome', compact('latestArticles'));
});

Route::get('/dashboard', function () {
    /** @var \App\Models\User $authUser */
    $authUser = auth()->user();
    $membership = $authUser->membership;
    $recentArticles = Article::with('author')
        ->where('status', ArticleStatus::Published)
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->orderByDesc('published_at')
        ->limit(6)
        ->get();

    return view('dashboard', compact('membership', 'recentArticles'));
})->middleware(['auth', 'verified'])->name('dashboard');

// ---------------------------------------------------------------------------
// Sitemap & SEO
// ---------------------------------------------------------------------------
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// ---------------------------------------------------------------------------
// Admin panel — core routes (dashboard + user management)
// ---------------------------------------------------------------------------
Route::prefix('admin')->name('admin.')->group(function () {

    // ── Content management — authors & admins ────────────────────────────
    Route::middleware(['auth', 'role:author,admin'])->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');
    });

    // ── Admin-only ────────────────────────────────────────────────────────
    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::patch('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    });
});

// ---------------------------------------------------------------------------
// Profile
// ---------------------------------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
