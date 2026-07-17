<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

// ==========================================
// 1. TRASY PUBLICZNE (Dostępne dla każdego)
// ==========================================
Route::get('/', [HomeController::class, 'index'])->name('home');

// Autoryzacja dla gości (Tylko niezalogowani mogą wejść na login/rejestrację)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Wylogowanie (Dostępne dla zalogowanych)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ==========================================
// 2. TRASY DLA ADMINISTRATORA (Tylko rola: admin)
// ==========================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('users', AdminController::class);
});

// ==========================================
// 3. TRASY DLA MODERATORA (Role: moderator lub admin)
// ==========================================
Route::middleware(['auth', 'role:moderator,admin'])->prefix('moderator')->name('moderator.')->group(function () {
    Route::get('/dashboard', [ProductController::class, 'dashboard'])->name('dashboard');
    Route::resource('products', ProductController::class);
});

// ==========================================
// 4. TRASY KOSZYKA (Dostępne dla zalogowanych)
// ==========================================
Route::middleware('auth')->group(function () {
    Route::get('/koszyk', [CartController::class, 'index'])->name('cart.index');
    Route::post('/koszyk/dodaj/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/koszyk/usun/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/koszyk/zamow', [CartController::class, 'checkout'])->name('cart.checkout');
});