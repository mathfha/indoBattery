<?php

use App\Http\Controllers\BuildAssetController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ReviewMediaController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\WarrantyPreviewController;
use App\Http\Controllers\WarrantyReceiptPdfController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
Route::get('/profile', ProfileController::class)->name('profile');
Route::get('/produk', ProductController::class)->name('products');
Route::get('/cek-garansi', [WarrantyPreviewController::class, 'show'])->name('warranty');
Route::post('/cek-garansi', [WarrantyPreviewController::class, 'check'])
    ->middleware('throttle:10,1')
    ->name('warranty.check');
Route::get('/garansi/{code}/struk.pdf', WarrantyReceiptPdfController::class)
    ->middleware(['signed', 'throttle:10,1'])
    ->name('warranty.pdf');
Route::get('/ulasan', ReviewController::class)->name('reviews');
Route::get('/images/reviews/{filename}', ReviewMediaController::class)
    ->where('filename', '[A-Za-z0-9._-]+')
    ->name('reviews.media');
Route::get('/build/assets/{filename}', BuildAssetController::class)
    ->where('filename', '[A-Za-z0-9._-]+')
    ->name('build.assets');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
