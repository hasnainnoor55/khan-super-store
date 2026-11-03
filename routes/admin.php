<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MailPreviewController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\Admin\ReviewController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin routes  (all URLs start with /admin)
|--------------------------------------------------------------------------
| Everything inside the "admin" middleware group is only for admin users.
| Products and categories are found by their numeric id ({product:id}).
*/

Route::prefix('admin')->name('admin.')->group(function () {

    // Login page: open to everyone
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:20,1')->name('login.store');

    // Protected area: admins only
    Route::middleware('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // Orders (Step 18)
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{orderNumber}', [OrderController::class, 'show'])
            ->where('orderNumber', 'KSS-\d{8}-\d{4,}')
            ->name('orders.show');
        Route::patch('/orders/{orderNumber}/status', [OrderController::class, 'updateStatus'])
            ->where('orderNumber', 'KSS-\d{8}-\d{4,}')
            ->name('orders.status');

        // Products (Step 19)
        Route::get('/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product:id}/edit', [ProductController::class, 'edit'])->whereNumber('product')->name('products.edit');
        Route::put('/products/{product:id}', [ProductController::class, 'update'])->whereNumber('product')->name('products.update');
        Route::delete('/products/{product:id}', [ProductController::class, 'destroy'])->whereNumber('product')->name('products.destroy');
        Route::patch('/products/{product:id}/toggle', [ProductController::class, 'toggle'])->whereNumber('product')->name('products.toggle');

        // Product gallery images (Step 20)
        Route::post('/products/{product:id}/images', [ProductImageController::class, 'store'])
            ->whereNumber('product')->name('products.images.store');
        Route::patch('/products/{product:id}/images/{image:id}/main', [ProductImageController::class, 'makeMain'])
            ->whereNumber(['product', 'image'])->name('products.images.main');
        Route::delete('/products/{product:id}/images/{image:id}', [ProductImageController::class, 'destroy'])
            ->whereNumber(['product', 'image'])->name('products.images.destroy');

        // Categories (Step 19)
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{category:id}/edit', [CategoryController::class, 'edit'])->whereNumber('category')->name('categories.edit');
        Route::put('/categories/{category:id}', [CategoryController::class, 'update'])->whereNumber('category')->name('categories.update');
        Route::delete('/categories/{category:id}', [CategoryController::class, 'destroy'])->whereNumber('category')->name('categories.destroy');
        Route::patch('/categories/{category:id}/toggle', [CategoryController::class, 'toggle'])->whereNumber('category')->name('categories.toggle');

        // Reviews (Step 22)
        Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
        Route::patch('/reviews/{review:id}/toggle', [ReviewController::class, 'toggle'])->whereNumber('review')->name('reviews.toggle');
        Route::delete('/reviews/{review:id}', [ReviewController::class, 'destroy'])->whereNumber('review')->name('reviews.destroy');

        // Contact messages (Step 25B)
        Route::get('/messages', [ContactController::class, 'index'])->name('contacts.index');
        Route::get('/messages/{contact:id}', [ContactController::class, 'show'])->whereNumber('contact')->name('contacts.show');
        Route::patch('/messages/{contact:id}/toggle', [ContactController::class, 'toggle'])->whereNumber('contact')->name('contacts.toggle');
        Route::delete('/messages/{contact:id}', [ContactController::class, 'destroy'])->whereNumber('contact')->name('contacts.destroy');

        // Email preview with the latest order (Step 24). Works only on a local computer.
        Route::get('/mail-preview/{type}', [MailPreviewController::class, 'show'])
            ->where('type', 'customer|admin')
            ->name('mail.preview');
    });
});