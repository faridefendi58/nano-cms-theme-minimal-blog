<?php

use App\Core\PluginManager;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PluginController as AdminPluginController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\Admin\ThemeController as AdminThemeController;
use App\Http\Controllers\Admin\ThemePagesController as AdminThemePagesController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $blogActive = app(PluginManager::class)->active()->contains(fn ($p) => $p->slug() === 'blog');

    $latestArticles = $blogActive
        ? \Plugins\Blog\Models\Article::with('author')
            ->where('status', \Plugins\Blog\Enums\ArticleStatus::Published)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->limit(3)
            ->get()
        : collect();

    return view('welcome', compact('latestArticles'));
})->name('home');

Route::get('/dashboard', function () {
    /** @var \App\Models\User $authUser */
    $authUser = auth()->user();
    $membership = $authUser->membership;

    $blogActive = app(PluginManager::class)->active()->contains(fn ($p) => $p->slug() === 'blog');

    $recentArticles = $blogActive
        ? \Plugins\Blog\Models\Article::with('author')
            ->where('status', \Plugins\Blog\Enums\ArticleStatus::Published)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->limit(6)
            ->get()
        : collect();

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

        // Plugin management
        Route::get('/plugins', [AdminPluginController::class, 'index'])->name('plugins.index');
        Route::post('/plugins/{slug}/toggle', [AdminPluginController::class, 'toggle'])->name('plugins.toggle');

        // Theme management
        Route::get('/themes', [AdminThemeController::class, 'index'])->name('themes.index');
        Route::post('/themes/{slug}/activate', [AdminThemeController::class, 'activate'])->name('themes.activate');

        // Theme pages management
        Route::get('/themes/{themeSlug}/pages', [AdminThemePagesController::class, 'index'])
            ->name('theme-pages.index');
        Route::get('/themes/{themeSlug}/pages/create', [AdminThemePagesController::class, 'create'])
            ->name('theme-pages.create');
        Route::post('/themes/{themeSlug}/pages', [AdminThemePagesController::class, 'store'])
            ->name('theme-pages.store');
        Route::get('/themes/{themeSlug}/pages/{pageSlug}/edit', [AdminThemePagesController::class, 'edit'])
            ->name('theme-pages.edit');
        Route::patch('/themes/{themeSlug}/pages/{pageSlug}', [AdminThemePagesController::class, 'update'])
            ->name('theme-pages.update');
        Route::delete('/themes/{themeSlug}/pages/{pageSlug}', [AdminThemePagesController::class, 'destroy'])
            ->name('theme-pages.destroy');

        // Site settings
        Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings.index');
        Route::patch('/settings', [AdminSettingsController::class, 'update'])->name('settings.update');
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

// ---------------------------------------------------------------------------
// Theme pages — must be last to avoid shadowing any named routes above
// ---------------------------------------------------------------------------
Route::get('/{slug}', [PageController::class, 'show'])->name('page.show');
