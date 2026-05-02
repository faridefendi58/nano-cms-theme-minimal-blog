<?php

use App\Core\PluginManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Plugins\Blog\Enums\ArticleStatus;
use Plugins\Blog\Models\Article;
use Plugins\Membership\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use Plugins\Membership\Http\Controllers\Admin\PlanController as AdminPlanController;
use Plugins\Membership\Http\Controllers\MembershipController;


Route::get('/dashboard', function (Request $request) {
    $authUser = $request->user();
    $membership = $authUser?->membership;

    $blogActive = app(PluginManager::class)->active()->contains(fn ($p) => $p->slug() === 'blog');

    $recentArticles = $blogActive
        ? Article::with('author')
            ->where('status', ArticleStatus::Published)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->limit(6)
            ->get()
        : collect();

    return view('dashboard', compact('membership', 'recentArticles'));
})->middleware(['auth', 'verified'])->name('dashboard');

// ---------------------------------------------------------------------------
// Membership — authenticated users
// ---------------------------------------------------------------------------
Route::middleware('auth')->prefix('membership')->name('membership.')->group(function () {
    Route::get('/', [MembershipController::class, 'show'])->name('show');
    Route::get('/upload', [MembershipController::class, 'create'])->name('create');
    Route::post('/upload', [MembershipController::class, 'store'])->name('store');

    // Plan-based order flow
    Route::get('/plans', [MembershipController::class, 'plans'])->name('plans');
    Route::get('/plans/{plan:slug}/order', [MembershipController::class, 'order'])->name('order');
    Route::post('/plans/{plan:slug}/order', [MembershipController::class, 'placeOrder'])->name('placeOrder');
    Route::get('/invoice/{membership}', [MembershipController::class, 'invoice'])->name('invoice');
    Route::post('/invoice/{membership}/proof', [MembershipController::class, 'submitProof'])
        ->name('submitProof')
        ->middleware('throttle:5,1');
});

// ---------------------------------------------------------------------------
// Admin — payments & plans (admin-only)
// ---------------------------------------------------------------------------
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    // Payments
    Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
    Route::get('/payments/{payment}', [AdminPaymentController::class, 'show'])->name('payments.show');
    Route::get('/payments/{payment}/proof', [AdminPaymentController::class, 'proof'])
        ->name('payments.proof');
    Route::patch('/payments/{payment}/approve', [AdminPaymentController::class, 'approve'])
        ->name('payments.approve');
    Route::patch('/payments/{payment}/reject', [AdminPaymentController::class, 'reject'])
        ->name('payments.reject');

    // Plans
    Route::get('/plans', [AdminPlanController::class, 'index'])->name('plans.index');
    Route::get('/plans/create', [AdminPlanController::class, 'create'])->name('plans.create');
    Route::post('/plans', [AdminPlanController::class, 'store'])->name('plans.store');
    Route::get('/plans/{plan}/edit', [AdminPlanController::class, 'edit'])->name('plans.edit');
    Route::patch('/plans/{plan}', [AdminPlanController::class, 'update'])->name('plans.update');
    Route::delete('/plans/{plan}', [AdminPlanController::class, 'destroy'])->name('plans.destroy');
    Route::patch('/plans/{plan}/toggle', [AdminPlanController::class, 'toggle'])->name('plans.toggle');
});
