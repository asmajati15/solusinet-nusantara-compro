<?php

use App\Domain\Admin\Content\DashboardController;
use App\Domain\Admin\Content\Service\ServiceController;
use App\Domain\Admin\Content\Product\ProductController;
use App\Domain\Admin\Content\News\NewsController;
use App\Domain\Admin\Content\Gallery\GalleryController;
use App\Domain\Admin\Content\Subscription\SubscriptionRequestController;
use Illuminate\Support\Facades\Route;

// Dashboard
Route::middleware('auth:admin')->name('admin.')->group(function () {
    
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::name('subscription.')->prefix('subscription')->group(function () {
        Route::get('/', [SubscriptionRequestController::class, 'index'])->name('index');
        Route::get('/tables', [SubscriptionRequestController::class, 'tables'])->name('tables');
        Route::get('/{id}/show', [SubscriptionRequestController::class, 'show'])->name('show');
        Route::put('/', [SubscriptionRequestController::class, 'update'])->name('update');
        Route::delete('/', [SubscriptionRequestController::class, 'delete'])->name('delete');
    });
    
    Route::name('service.')->prefix('service')->group(function () {
        Route::get('/', [ServiceController::class, 'index'])->name('index');
        Route::get('/tables', [ServiceController::class, 'tables'])->name('tables');
        Route::get('/create', [ServiceController::class, 'create'])->name('create');
        Route::post('/', [ServiceController::class, 'store'])->name('store');
        Route::get('/{id}/show', [ServiceController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [ServiceController::class, 'edit'])->name('edit');
        Route::put('/', [ServiceController::class, 'update'])->name('update');
        Route::delete('/', [ServiceController::class, 'delete'])->name('delete');
    });

    Route::name('product.')->prefix('product')->group(function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/tables', [ProductController::class, 'tables'])->name('tables');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/', [ProductController::class, 'store'])->name('store');
        Route::get('/{id}/show', [ProductController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::put('/', [ProductController::class, 'update'])->name('update');
        Route::delete('/', [ProductController::class, 'delete'])->name('delete');
    });

    Route::name('news.')->prefix('news')->group(function () {
        Route::get('/', [NewsController::class, 'index'])->name('index');
        Route::get('/tables', [NewsController::class, 'tables'])->name('tables');
        Route::get('/create', [NewsController::class, 'create'])->name('create');
        Route::post('/', [NewsController::class, 'store'])->name('store');
        Route::get('/{id}/show', [NewsController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [NewsController::class, 'edit'])->name('edit');
        Route::put('/', [NewsController::class, 'update'])->name('update');
        Route::delete('/', [NewsController::class, 'delete'])->name('delete');
    });

    Route::name('gallery.')->prefix('gallery')->group(function () {
        Route::get('/', [GalleryController::class, 'index'])->name('index');
        Route::get('/tables', [GalleryController::class, 'tables'])->name('tables');
        Route::get('/create', [GalleryController::class, 'create'])->name('create');
        Route::post('/', [GalleryController::class, 'store'])->name('store');
        Route::get('/{id}/show', [GalleryController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [GalleryController::class, 'edit'])->name('edit');
        Route::put('/', [GalleryController::class, 'update'])->name('update');
        Route::delete('/', [GalleryController::class, 'delete'])->name('delete');
    });

    Route::name('contact.')->prefix('contact')->group(function () {
        Route::get('/', [App\Domain\Admin\Content\Contact\ContactController::class, 'index'])->name('index');
        Route::get('/tables', [App\Domain\Admin\Content\Contact\ContactController::class, 'tables'])->name('tables');
        Route::get('/{id}/show', [App\Domain\Admin\Content\Contact\ContactController::class, 'show'])->name('show');
        Route::delete('/', [App\Domain\Admin\Content\Contact\ContactController::class, 'delete'])->name('delete');
    });
});
