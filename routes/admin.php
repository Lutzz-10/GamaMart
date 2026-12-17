<?php

use App\Http\Controllers\Admin\AffiliateController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\ReportController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('promotions', PromotionController::class)->except(['show']);
        Route::post('/products/fetch-affiliate', [ProductController::class, 'fetchAffiliateMetadata'])
            ->name('products.fetchAffiliate');
        Route::resource('products', ProductController::class)->except(['show']);
        Route::resource('posts', PostController::class)->except(['show']);
        Route::patch('/hero-slides/{heroSlide}/toggle', [HeroSlideController::class, 'toggleActive'])
            ->name('hero-slides.toggle');
        Route::resource('hero-slides', HeroSlideController::class)->except(['show']);

        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');

        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('/affiliate', [AffiliateController::class, 'index'])->name('affiliate.index');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    });
