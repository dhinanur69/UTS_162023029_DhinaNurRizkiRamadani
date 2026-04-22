<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('index');
})->name('home');

//Halaman Login
Route::get('/login',[AuthController::class,'showLogin'])->name('login');

// Proses Login
Route::post('/login',[AuthController::class,'login'])->name('login.proses');
Route::get('/logout',[AuthController::class,'logout'])->name('logout');

Route::get('/product', [ProductController::class, 'index'])->name('product');

Route::post('/product/store', [ProductController::class, 'store'])->name('products.store');
