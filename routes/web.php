<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function() {
    Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.process');

    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function() {
    Route::resource('category', CategoryController::class);
    Route::resource('product', ProductController::class);
    Route::resource('supplier', SupplierController::class);
    Route::resource('stockTransaction', StockTransactionController::class)->only(['index', 'create', 'store', 'show']);
    Route::resource('admin', UserController::class)->except('destroy')->middleware('can:manage-users');

    Route::patch('/admin/{id}/toggle', [UserController::class, 'toggleActive'])->name('admin.toggle')->middleware('can:manage-users');

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});