<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CarController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PriceImageController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\SalesPersonController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\SiteController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::controller(SiteController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/mobil', 'cars')->name('cars');
    Route::get('/mobil/{car:slug}', 'car')->name('car');
    Route::get('/harga', 'prices')->name('prices');
    Route::get('/promo', 'promos')->name('promos');
    Route::get('/promo/{promo:slug}', 'promo')->name('promo');
    Route::get('/galeri', 'gallery')->name('gallery');
    Route::get('/kontak', 'contact')->name('contact');
    Route::get('/sitemap.xml', 'sitemap')->name('sitemap');
    Route::get('/robots.txt', 'robots');
});

Route::get('/simulasi-kredit', [LeadController::class, 'create'])->name('simulation');
Route::post('/simulasi-kredit', [LeadController::class, 'store'])->middleware('throttle:5,1')->name('simulation.store');

Route::prefix('admin')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'form'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    });

    Route::middleware(['auth', 'auth.session', EnsureAdmin::class])->name('admin.')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::put('/password', [AuthController::class, 'password'])->name('password');

        Route::controller(DashboardController::class)->group(function () {
            Route::get('/', 'index')->name('dashboard');
            Route::patch('/prospek/{lead}', 'updateLead')->name('leads.update');
            Route::delete('/prospek/{lead}', 'destroyLead')->name('leads.destroy');
            Route::get('/galeri', 'deliveries')->name('deliveries');
            Route::post('/galeri', 'storeDelivery')->name('deliveries.store');
            Route::delete('/galeri/{delivery}', 'destroyDelivery')->name('deliveries.destroy');
        });

        Route::get('/konten/{group?}', [ContentController::class, 'edit'])->name('content');
        Route::put('/konten/{group}', [ContentController::class, 'update'])->name('content.update');
        Route::resource('pengguna', UserController::class)->parameters(['pengguna' => 'user'])->names('users')->except('show');

        Route::resource('unit', CarController::class)->parameters(['unit' => 'car'])->names('cars')->except('show');
        Route::put('/foto-harga/teks', [PriceImageController::class, 'toggleText'])->name('price-images.text');
        Route::resource('foto-harga', PriceImageController::class)->parameters(['foto-harga' => 'priceImage'])->names('price-images')->except('show');
        Route::get('/profil-sales/utama', [SalesPersonController::class, 'main'])->name('sales.main');
        Route::resource('profil-sales', SalesPersonController::class)->parameters(['profil-sales' => 'salesPerson'])->names('sales')->except('show');
        Route::resource('banner', BannerController::class)->names('banners')->except('show');
        Route::resource('promo', PromoController::class)->names('promos')->except('show');
        Route::delete('/foto/{image}', [CarController::class, 'destroyImage'])->name('images.destroy');
        Route::patch('/foto/{image}/utama', [CarController::class, 'primaryImage'])->name('images.primary');
    });
});
