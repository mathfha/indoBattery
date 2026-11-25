<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
Route::view('/profile', 'pages.pending', ['pageTitle' => 'Profil'])->name('profile');
Route::view('/produk', 'pages.pending', ['pageTitle' => 'Produk'])->name('products');
Route::view('/cek-garansi', 'pages.pending', ['pageTitle' => 'Cek Garansi'])->name('warranty');
Route::view('/ulasan', 'pages.pending', ['pageTitle' => 'Ulasan'])->name('reviews');
