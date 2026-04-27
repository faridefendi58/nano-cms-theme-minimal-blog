<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use App\Models\Article;
use App\Enums\ArticleStatus;
use Illuminate\Support\Facades\Route;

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
    $recentArticles = \App\Models\Article::with('author')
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
// Articles — public listing & detail (guest-accessible, policy gates premium)
// ---------------------------------------------------------------------------
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');

// ---------------------------------------------------------------------------
// Articles — write actions (authors & admins only)
// ---------------------------------------------------------------------------
Route::middleware(['auth', 'role:author,admin'])->group(function () {
    Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('/articles/{article:slug}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/articles/{article:slug}', [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('/articles/{article:slug}', [ArticleController::class, 'destroy'])->name('articles.destroy');
});

// ---------------------------------------------------------------------------
// Membership — authenticated users
// ---------------------------------------------------------------------------
Route::middleware('auth')->prefix('membership')->name('membership.')->group(function () {
    Route::get('/', [MembershipController::class, 'show'])->name('show');
    Route::get('/upload', [MembershipController::class, 'create'])->name('create');
    Route::post('/upload', [MembershipController::class, 'store'])->name('store');
});

// ---------------------------------------------------------------------------
// Admin — payments management
// ---------------------------------------------------------------------------
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        // Users
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::patch('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        // Articles
        Route::get('/articles', [AdminArticleController::class, 'index'])->name('articles.index');
        Route::delete('/articles/{article}', [AdminArticleController::class, 'destroy'])
            ->name('articles.destroy');

        // Payments
        Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::get('/payments/{payment}', [AdminPaymentController::class, 'show'])->name('payments.show');
        Route::get('/payments/{payment}/proof', [AdminPaymentController::class, 'proof'])
            ->name('payments.proof');
        Route::patch('/payments/{payment}/approve', [AdminPaymentController::class, 'approve'])
            ->name('payments.approve');
        Route::patch('/payments/{payment}/reject', [AdminPaymentController::class, 'reject'])
            ->name('payments.reject');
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


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ---------------------------------------------------------------------------
// Articles — public listing & detail (guest-accessible, policy gates premium)
// ---------------------------------------------------------------------------
Route::get('/articles', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/articles/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');

// ---------------------------------------------------------------------------
// Articles — write actions (authors & admins only)
// ---------------------------------------------------------------------------
Route::middleware(['auth', 'role:author,admin'])->group(function () {
    Route::get('/articles/create', [ArticleController::class, 'create'])->name('articles.create');
    Route::post('/articles', [ArticleController::class, 'store'])->name('articles.store');
    Route::get('/articles/{article:slug}/edit', [ArticleController::class, 'edit'])->name('articles.edit');
    Route::put('/articles/{article:slug}', [ArticleController::class, 'update'])->name('articles.update');
    Route::delete('/articles/{article:slug}', [ArticleController::class, 'destroy'])->name('articles.destroy');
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
