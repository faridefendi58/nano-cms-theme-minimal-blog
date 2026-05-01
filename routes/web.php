<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PluginController as AdminPluginController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\Admin\ThemeController as AdminThemeController;
use App\Http\Controllers\Admin\ThemeCustomizeController as AdminThemeCustomizeController;
use App\Http\Controllers\Admin\ThemePagesController as AdminThemePagesController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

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
        Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::patch('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        // Plugin management
        Route::get('/plugins', [AdminPluginController::class, 'index'])->name('plugins.index');
        Route::post('/plugins/upload', [AdminPluginController::class, 'upload'])->name('plugins.upload');
        Route::post('/plugins/{slug}/toggle', [AdminPluginController::class, 'toggle'])->name('plugins.toggle');

        // Theme management
        Route::get('/themes', [AdminThemeController::class, 'index'])->name('themes.index');
        Route::get('/themes/{slug}/screenshot', [AdminThemeController::class, 'screenshot'])
            ->name('themes.screenshot');
        Route::post('/themes/{slug}/activate', [AdminThemeController::class, 'activate'])->name('themes.activate');

        // Theme marketplace — list available themes and install from registry
        Route::get('/themes/marketplace', [AdminThemeController::class, 'marketplace'])
            ->name('themes.marketplace');
        Route::post('/themes/marketplace/refresh', [AdminThemeController::class, 'refreshMarketplace'])
            ->name('themes.marketplace.refresh');
        Route::post('/themes/marketplace/{slug}/install', [AdminThemeController::class, 'installFromMarketplace'])
            ->name('themes.marketplace.install');

        // Upload a theme ZIP manually
        Route::post('/themes/upload', [AdminThemeController::class, 'upload'])->name('themes.upload');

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

        // Theme customization workspace (identity + menu), nested under themes
        Route::get('/themes/{themeSlug}/customize', [AdminThemeCustomizeController::class, 'index'])
            ->name('theme-customize.index');
        Route::get('/themes/{themeSlug}/customize/identity', [AdminThemeCustomizeController::class, 'identity'])
            ->name('theme-customize.identity');
        Route::post('/themes/{themeSlug}/customize/identity', [AdminThemeCustomizeController::class, 'updateIdentity'])
            ->name('theme-customize.identity.update');
        Route::get('/themes/{themeSlug}/customize/menu', [AdminThemeCustomizeController::class, 'menu'])
            ->name('theme-customize.menu');
        Route::post('/themes/{themeSlug}/customize/menu', [AdminThemeCustomizeController::class, 'updateMenu'])
            ->name('theme-customize.menu.update');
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
