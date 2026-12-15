<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\BannerController as AdminBannerController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;

use App\Http\Controllers\PageController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\PasswordResetController;

use App\Http\Controllers\PaymentController;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'send'])->middleware('throttle:5,1');
Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [CartController::class, 'add']);
Route::post('/cart/update', [CartController::class, 'update']);
Route::post('/cart/remove', [CartController::class, 'remove']);
Route::post('/cart/clear', [CartController::class, 'clear']);
Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->middleware('throttle:10,1');
Route::post('/cart/coupon/remove', [CartController::class, 'removeCoupon']);

Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist');
Route::post('/wishlist/toggle', [WishlistController::class, 'toggle']);
Route::post('/wishlist/clear', [WishlistController::class, 'clear']);


Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class, 'index'])->name('account');
    Route::post('/account', [AccountController::class, 'update']);
});

Route::middleware('auth')->group(function () {
    Route::get('/account', [AccountController::class, 'index'])->name('account');
    Route::post('/account', [AccountController::class, 'update']);
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
    Route::post('/checkout', [CheckoutController::class, 'store']);
    Route::get('/orders/{number}', [OrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{number}/pay', [PaymentController::class, 'start']);
    Route::post('/product/{slug}/review', [ReviewController::class, 'store']);
});

Route::middleware(['auth', AdminOnly::class])->prefix('admin')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('admin.orders');
    Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
    Route::post('/orders/{id}', [AdminOrderController::class, 'update'])->name('admin.orders.update');
    Route::get('/products', [AdminProductController::class, 'index']);

    Route::get('/products/create', [AdminProductController::class, 'create']);
    Route::post('/products', [AdminProductController::class, 'store']);
    Route::get('/products/{id}/edit', [AdminProductController::class, 'edit']);
    Route::post('/products/{id}', [AdminProductController::class, 'update']);
    Route::post('/products/{id}/delete', [AdminProductController::class, 'destroy']);

    Route::get('/categories', [AdminCategoryController::class, 'index']);
    Route::post('/categories', [AdminCategoryController::class, 'store']);
    Route::post('/categories/{id}', [AdminCategoryController::class, 'update']);
    Route::post('/categories/{id}/delete', [AdminCategoryController::class, 'destroy']);

    Route::get('/brands', [AdminBrandController::class, 'index']);
    Route::post('/brands', [AdminBrandController::class, 'store']);
    Route::post('/brands/{id}', [AdminBrandController::class, 'update']);
    Route::post('/brands/{id}/delete', [AdminBrandController::class, 'destroy']);

    Route::get('/banners', [AdminBannerController::class, 'index']);
    Route::get('/banners/create', [AdminBannerController::class, 'create']);
    Route::post('/banners', [AdminBannerController::class, 'store']);
    Route::get('/banners/{id}/edit', [AdminBannerController::class, 'edit']);
    Route::post('/banners/{id}', [AdminBannerController::class, 'update']);
    Route::post('/banners/{id}/delete', [AdminBannerController::class, 'destroy']);

    Route::get('/customers', [AdminCustomerController::class, 'index']);
    Route::get('/settings', [AdminSettingController::class, 'edit']);
    Route::post('/settings', [AdminSettingController::class, 'update']);

    Route::get('/messages', [AdminMessageController::class, 'index']);
    Route::get('/messages/{id}', [AdminMessageController::class, 'show']);
    Route::post('/messages/{id}/delete', [AdminMessageController::class, 'destroy']);

    Route::get('/reviews', [AdminReviewController::class, 'index']);
    Route::post('/reviews/{id}/toggle', [AdminReviewController::class, 'toggle']);
    Route::post('/reviews/{id}/delete', [AdminReviewController::class, 'destroy']);

    Route::get('/coupons', [AdminCouponController::class, 'index']);
    Route::get('/coupons/create', [AdminCouponController::class, 'create']);
    Route::post('/coupons', [AdminCouponController::class, 'store']);
    Route::get('/coupons/{id}/edit', [AdminCouponController::class, 'edit']);
    Route::post('/coupons/{id}', [AdminCouponController::class, 'update']);
    Route::post('/coupons/{id}/delete', [AdminCouponController::class, 'destroy']);
});

Route::post('/product-images/{id}/delete', [AdminProductController::class, 'destroyImage']);

// গেটওয়ে কাস্টমারকে এই তিন ঠিকানায় ফেরত পাঠায়। এখানে সেশন আর CSRF চেক বন্ধ রাখি,
// কারণ এটা অন্য সাইট থেকে আসে, আর সেশন চালু থাকলে কাস্টমারের লগইনের কুকি বদলে যেত।
Route::withoutMiddleware([StartSession::class, ShareErrorsFromSession::class, ValidateCsrfToken::class])
    ->group(function () {
        Route::post('/payment/success', [PaymentController::class, 'success']);
        Route::post('/payment/fail', [PaymentController::class, 'fail']);
        Route::post('/payment/cancel', [PaymentController::class, 'cancel']);
    });

// কোনো ঠিকানা না মিললে 404 দেখাবে (এতে লগইন অবস্থাও ঠিকমতো বোঝা যায়)
Route::fallback(function () {
    abort(404);
});

