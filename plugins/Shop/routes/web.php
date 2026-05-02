<?php

use Illuminate\Support\Facades\Route;
use Plugins\Shop\Http\Controllers\Admin\CouponController as AdminCouponController;
use Plugins\Shop\Http\Controllers\Admin\OrderController as AdminOrderController;
use Plugins\Shop\Http\Controllers\Admin\ProductCategoryController as AdminProductCategoryController;
use Plugins\Shop\Http\Controllers\Admin\ProductController as AdminProductController;
use Plugins\Shop\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use Plugins\Shop\Http\Controllers\CartController;
use Plugins\Shop\Http\Controllers\CheckoutController;
use Plugins\Shop\Http\Controllers\OrderController;
use Plugins\Shop\Http\Controllers\ShopController;

// ---------------------------------------------------------------------------
// Storefront — public
// ---------------------------------------------------------------------------
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/{product:slug}', [ShopController::class, 'show'])->name('shop.show');

// ---------------------------------------------------------------------------
// Cart — public (session-based)
// ---------------------------------------------------------------------------
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add/{product}', [CartController::class, 'add'])->name('add');
    Route::patch('/update/{productId}', [CartController::class, 'update'])->name('update');
    Route::delete('/remove/{productId}', [CartController::class, 'remove'])->name('remove');
    Route::delete('/', [CartController::class, 'clear'])->name('clear');
    Route::post('/coupon', [CartController::class, 'applyCoupon'])->name('coupon.apply');
    Route::delete('/coupon', [CartController::class, 'removeCoupon'])->name('coupon.remove');
});

// ---------------------------------------------------------------------------
// Checkout — public (guest allowed)
// ---------------------------------------------------------------------------
Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', [CheckoutController::class, 'index'])->name('index');
    Route::post('/', [CheckoutController::class, 'store'])->name('store');
    Route::get('/success/{order:order_number}', [CheckoutController::class, 'success'])->name('success');
});

// ---------------------------------------------------------------------------
// Customer orders — authenticated
// ---------------------------------------------------------------------------
Route::prefix('orders')->name('orders.')->middleware('auth')->group(function () {
    Route::get('/', [OrderController::class, 'index'])->name('index');
    Route::get('/{order:order_number}', [OrderController::class, 'show'])->name('show');
    Route::post('/{order:order_number}/proof', [OrderController::class, 'uploadProof'])
        ->name('proof')
        ->middleware('throttle:5,1');
});

// ---------------------------------------------------------------------------
// Admin — shop management (admin only)
// ---------------------------------------------------------------------------
Route::prefix('admin/shop')->name('admin.shop.')->middleware(['auth', 'role:admin'])->group(function () {

    // Products
    Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [AdminProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])->name('products.destroy');
    Route::patch('/products/{product}/toggle', [AdminProductController::class, 'toggle'])->name('products.toggle');

    // Product categories
    Route::get('/categories', [AdminProductCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [AdminProductCategoryController::class, 'store'])->name('categories.store');
    Route::delete('/categories/{category}', [AdminProductCategoryController::class, 'destroy'])->name('categories.destroy');

    // Orders
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

    // Coupons
    Route::get('/coupons', [AdminCouponController::class, 'index'])->name('coupons.index');
    Route::post('/coupons', [AdminCouponController::class, 'store'])->name('coupons.store');
    Route::delete('/coupons/{coupon}', [AdminCouponController::class, 'destroy'])->name('coupons.destroy');
    Route::patch('/coupons/{coupon}/toggle', [AdminCouponController::class, 'toggle'])->name('coupons.toggle');

    // Settings
    Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings');
    Route::post('/settings', [AdminSettingsController::class, 'update'])->name('settings.update');
});
