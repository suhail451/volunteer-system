<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

/* ---------- Module A: authentication ---------- */
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1');
});
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

/* ---------- Module B: events and roles (added next) ---------- */

/* ---------- Module C: signups (added later) ---------- */

/* ---------- Module D: certificates and verification (added later) ---------- */

/* ---------- Admin area (admin only) ---------- */
Route::middleware(['auth', EnsureUserIsAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    // Temporary placeholder, replaced by the real dashboard later
    Route::get('/', fn () => 'Admin area works')->name('dashboard');
});