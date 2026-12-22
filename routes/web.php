<?php

use App\Http\Controllers\Admin\AttendanceController;
use App\Http\Controllers\Admin\CertificateController as AdminCertificateController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\EventRoleController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\SignupController;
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

/* ---------- Module B: public events ---------- */
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

/* ---------- Module C: signups ---------- */
Route::middleware('auth')->group(function () {
    Route::get('/my', [SignupController::class, 'activity'])->name('my.activity');
    Route::post('/roles/{role}/signup', [SignupController::class, 'store'])->name('signups.store');
    Route::delete('/signups/{signup}', [SignupController::class, 'destroy'])->name('signups.destroy');
});

/* ---------- Module D: certificates ---------- */
Route::get('/certificates/{certificate}', [CertificateController::class, 'show'])
    ->middleware('auth')->name('certificates.show');
// Public: anyone can verify a certificate number (limited to 30 checks a minute)
Route::get('/verify', [CertificateController::class, 'verify'])
    ->middleware('throttle:30,1')->name('verify');

/* ---------- Admin area (admin only) ---------- */
Route::middleware(['auth', EnsureUserIsAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard: totals and role fill rates
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Events: list, create, save, show, edit, update, delete
    Route::resource('events', AdminEventController::class);

    // Roles inside an event: add and delete only
    Route::post('events/{event}/roles', [EventRoleController::class, 'store'])->name('events.roles.store');
    Route::delete('roles/{role}', [EventRoleController::class, 'destroy'])->name('roles.destroy');

    // Attendance: see an event's confirmed volunteers, save times for one volunteer
    Route::get('events/{event}/attendance', [AttendanceController::class, 'index'])->name('events.attendance');
    Route::post('signups/{signup}/attendance', [AttendanceController::class, 'store'])->name('signups.attendance');

    // Certificates: pick an event, issue certificates by the hours rule
    Route::get('certificates', [AdminCertificateController::class, 'index'])->name('certificates.index');
    Route::post('events/{event}/certificates/{user}', [AdminCertificateController::class, 'store'])->name('certificates.store');
});