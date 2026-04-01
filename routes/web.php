<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingApprovalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\VehicleBookingController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLogin'])->name('login');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login.form');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin routes
    Route::middleware('role:admin')->group(function () {
        Route::resource('bookings', VehicleBookingController::class)->only(['index', 'create', 'store', 'show']);
        Route::resource('vehicles', VehicleController::class)->only(['index', 'store']);
        Route::resource('drivers', DriverController::class)->only(['index', 'store']);
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
    });

    // Approver routes
    Route::middleware('role:approver')->group(function () {
        Route::get('/approvals', [BookingApprovalController::class, 'index'])->name('approvals.index');
        Route::get('/approvals/{approval}', [BookingApprovalController::class, 'show'])->name('approvals.show');
        Route::post('/approvals/{approval}/respond', [BookingApprovalController::class, 'respond'])->name('approvals.respond');
    });
});
