<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SubscriptionController;
use Illuminate\Support\Facades\File;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/layanan', [HomeController::class, 'services'])->name('services');
Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/berita', [HomeController::class, 'news'])->name('news');
Route::get('/berita/{id}', [HomeController::class, 'newsDetail'])->name('news.detail');
Route::get('/kontak', [HomeController::class, 'contact'])->name('contact');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout Route
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Subscription Routes (Authenticated Users)
Route::middleware('auth')->group(function () {
    Route::get('/subscription/success', [SubscriptionController::class, 'success'])->name('subscription.success');
    Route::get('/subscription/{product}', [SubscriptionController::class, 'create'])->name('subscription.create');
    Route::post('/subscription', [SubscriptionController::class, 'store'])->name('subscription.store');

    // Customer Dashboard
    Route::prefix('customer')->name('customer.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Customer\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [\App\Http\Controllers\Customer\DashboardController::class, 'profile'])->name('profile');
        Route::put('/profile', [\App\Http\Controllers\Customer\DashboardController::class, 'updateProfile'])->name('profile.update');
        Route::get('/subscriptions', [\App\Http\Controllers\Customer\DashboardController::class, 'subscriptions'])->name('subscriptions.index');
        Route::get('/subscriptions/{id}', [\App\Http\Controllers\Customer\DashboardController::class, 'subscriptionDetail'])->name('subscriptions.show');
        Route::post('/subscriptions/{id}/cancel', [\App\Http\Controllers\Customer\DashboardController::class, 'cancelSubscription'])->name('subscriptions.cancel');
    });
});


Route::group(['prefix' => 'admin', 'name' => 'admin.'], function () {
    foreach (File::glob(app_path(). '/Domain/Admin/*/routes.php') as $route_file) {
        $array_file = explode("/",$route_file);
        $group = strtolower($array_file[count($array_file)-2]);

        Route::group(['middleware' => 'web', 'name' => $group], function () use ($route_file) {
            include_once $route_file;
        });
    }
});