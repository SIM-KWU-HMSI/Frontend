<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email'); // ← TAMBAHKAN NAME INI
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard placeholder (sementara)
Route::get('/dashboard', function () {
    if (!session('user_role')) {
        return redirect('/login');
    }
    return 'Dashboard User - Halo ' . session('user_name');
});

Route::get('/admin/dashboard', function () {
    if (session('user_role') !== 'admin') {
        return redirect('/login');
    }
    return 'Dashboard Admin - Halo ' . session('user_name');
});

// Catalog placeholder
Route::get('/catalog', function () {
    return 'Halaman Katalog Produk - Coming Soon';
});

// Admin Routes
Route::middleware(['auth.session'])->group(function () {
    // Admin pages
    Route::get('/admin/products', function () {
        return view('admin.products.index');
    })->name('admin.products');

    Route::get('/admin/expenses', function () {
        return view('admin.expenses.index');
    })->name('admin.expenses');

    // User pages
    Route::get('/catalog', function () {
        return view('user.catalog.index');
    })->name('catalog');

    Route::get('/cart', function () {
        return view('user.cart.index');
    })->name('cart');

    Route::get('/dashboard', function () {
        return view('dashboard.user');
    })->name('dashboard');

    Route::get('/admin/dashboard', function () {
        if (session('user_role') !== 'admin') {
            return redirect('/dashboard');
        }
        return view('dashboard.admin');
    })->name('admin.dashboard');
});
