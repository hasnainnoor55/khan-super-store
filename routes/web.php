<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Search engines (Step 25)
Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

// Categories (Step 8)
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{slug}', [CategoryController::class, 'show'])->name('categories.show');

// Shop, products, search (Steps 9-10)
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/search/suggest', [SearchController::class, 'suggest'])->middleware('throttle:60,1')->name('search.suggest');
Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/products/{slug}/quick-view', [ProductController::class, 'quickView'])->name('products.quick');

// Shopping cart (Step 11) + WhatsApp order from the cart (Step 23)
Route::prefix('cart')->name('cart.')->middleware('throttle:120,1')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::get('/whatsapp', [CartController::class, 'whatsapp'])->name('whatsapp');
    Route::post('/add', [CartController::class, 'add'])->name('add');
    Route::patch('/{product}', [CartController::class, 'update'])->whereNumber('product')->name('update');
    Route::delete('/{product}', [CartController::class, 'remove'])->whereNumber('product')->name('remove');
    Route::delete('/', [CartController::class, 'clear'])->name('clear');
});

// Wishlist toggle (Step 21): open to guests so they get a "please log in" answer
Route::post('/wishlist/toggle', [WishlistController::class, 'toggle'])->middleware('throttle:60,1')->name('wishlist.toggle');

// Content pages (Step 25B)
Route::get('/offers', [PageController::class, 'offers'])->name('offers');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms-and-conditions', [PageController::class, 'terms'])->name('terms');
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

// Authentication (Step 12): only for visitors who are NOT logged in
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:20,1');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1');

    Route::get('/forgot-password', [PasswordResetController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->middleware('throttle:6,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:10,1')->name('password.update');
});

// Logged-in customers only
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/account', [AccountController::class, 'index'])->name('account');
    Route::patch('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile');
    Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.password');

    // Wishlist page (Step 21)
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::delete('/wishlist', [WishlistController::class, 'clear'])->name('wishlist.clear');

    // Product reviews (Step 22)
    Route::post('/products/{slug}/reviews', [ReviewController::class, 'save'])->middleware('throttle:10,1')->name('reviews.save');
    Route::delete('/products/{slug}/reviews', [ReviewController::class, 'destroy'])->middleware('throttle:10,1')->name('reviews.destroy');

    // Checkout and order creation (Steps 13-14)
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
    Route::get('/order-confirmation/{orderNumber}', [CheckoutController::class, 'success'])
        ->where('orderNumber', 'KSS-\d{8}-\d{4,}')
        ->name('checkout.success');

    // My Orders (Step 15)
    Route::get('/my-orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/my-orders/{orderNumber}', [OrderController::class, 'show'])
        ->where('orderNumber', 'KSS-\d{8}-\d{4,}')
        ->name('orders.show');
});

// Admin panel (Step 16)
require __DIR__ . '/admin.php';