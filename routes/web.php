<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

// Welcome / Landing page (public)
Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome');

// ----------------------------
// Guest routes (only for non-logged-in users)
// ----------------------------
Route::middleware('guest')->group(function () {
    // Show registration form
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    // Handle registration
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    // Show login form
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    // Handle login
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

// ----------------------------
// Authenticated routes (only for logged-in users)
// ----------------------------
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Logout route
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ----------------------------
// Optional: Admin-only routes (example)
// ----------------------------
// Route::middleware(['auth', 'admin'])->group(function () {
//     Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
// });
