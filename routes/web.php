<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\BookingController;
use App\Http\Controllers\User\RoomController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminRoomController;
use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AdminUserController;



/* ====================================================
 * ROOT → Redirect berdasarkan status login
 * ==================================================== */
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

/* ====================================================
 * AUTH ROUTES (hanya untuk tamu)
 * ==================================================== */
Route::middleware('guest')->group(function () {
    Route::get('/login',  [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.post');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/* ====================================================
 * USER ROUTES — middleware: auth + role:user
 * ==================================================== */
Route::middleware(['auth', 'role:user'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Daftar & Detail Ruangan
    Route::get('/rooms',        [RoomController::class, 'index'])->name('rooms.index');
    Route::get('/rooms/{room}', [RoomController::class, 'show'])->name('rooms.show');

    // Booking Saya (resource)
    Route::get('/bookings/create',            [BookingController::class, 'create'])->name('bookings.create');
    
    Route::resource('bookings', BookingController::class)
         ->except(['create']); // 'create' perlu room_id, jadi manual
    Route::patch('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
});

/* ====================================================
 * ADMIN ROUTES — middleware: auth + role:admin
 * Prefix: /admin, Name prefix: admin.
 * ==================================================== */
Route::middleware(['auth', 'role:admin'])
     ->prefix('admin')
     ->name('admin.')
     ->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // CRUD Ruangan
    Route::resource('rooms', AdminRoomController::class);

    // Persetujuan Booking (pending)
    Route::get('/bookings',                        [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/all',                    [AdminBookingController::class, 'all'])->name('bookings.all');
    Route::get('/bookings/{booking}',              [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/approve',    [AdminBookingController::class, 'approve'])->name('bookings.approve');
    Route::patch('/bookings/{booking}/reject',     [AdminBookingController::class, 'reject'])->name('bookings.reject');

    // CRUD User
    Route::resource('users', AdminUserController::class);
    Route::patch('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
});
