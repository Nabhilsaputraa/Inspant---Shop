<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\UserController;

// Public Routes
Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes
Auth::routes(['register' => false]);

// Store Routes (Public)
Route::prefix('store')->name('store.')->group(function () {
    Route::get('/', [StoreController::class, 'index'])->name('index');
    Route::get('/cart', [StoreController::class, 'cart'])->name('cart');
    Route::post('/cart/add/{product}', [StoreController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/update', [StoreController::class, 'updateCart'])->name('cart.update');
    Route::post('/cart/clear', [StoreController::class, 'clearCart'])->name('cart.clear');
    Route::get('/cart/count', [StoreController::class, 'getCartCount'])->name('cart.count');
    Route::get('/check-stock/{product}', [StoreController::class, 'checkStock'])->name('check.stock');
});

// User Routes (Logged in)
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    
    // User transactions
    Route::resource('transactions', TransactionController::class)->except(['edit', 'update', 'destroy']);
    
    // Store checkout
    Route::post('/store/checkout', [StoreController::class, 'checkout'])->name('store.checkout');
});

// Admin Routes - SINGLE PAGE DASHBOARD
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Admin AJAX Routes
Route::middleware(['auth', 'admin'])->prefix('admin/ajax')->group(function () {
    Route::get('/products', [ProductController::class, 'ajaxIndex'])->name('admin.ajax.products');
    Route::post('/products', [ProductController::class, 'ajaxStore'])->name('admin.ajax.products.store');
    Route::get('/categories', [CategoryController::class, 'ajaxIndex'])->name('admin.ajax.categories');
    Route::post('/categories', [CategoryController::class, 'ajaxStore'])->name('admin.ajax.categories.store');
    Route::get('/transactions', [TransactionController::class, 'ajaxIndex'])->name('admin.ajax.transactions');
    Route::get('/users', [UserController::class, 'ajaxIndex'])->name('admin.ajax.users');
});