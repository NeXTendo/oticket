<?php

use App\Http\Controllers\AuditController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\SellerApplicationController;
use App\Http\Middleware\EnsureApiToken;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:6,1');

Route::middleware(EnsureApiToken::class)->group(function (): void {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::patch('/events/{event}', [EventController::class, 'update'])->name('events.update');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/organizers', [OrganizerController::class, 'index'])->name('organizers.index');
    Route::patch('/organizers/{organizer}', [OrganizerController::class, 'update'])->name('organizers.update');
    Route::get('/seller-applications', [SellerApplicationController::class, 'index'])->name('seller-applications.index');
    Route::post('/seller-applications/{sellerApplication}/approve', [SellerApplicationController::class, 'approve'])->name('seller-applications.approve');
    Route::post('/seller-applications/{sellerApplication}/resend-setup', [SellerApplicationController::class, 'resendSetup'])->name('seller-applications.resend-setup');
    Route::post('/seller-applications/{sellerApplication}/reject', [SellerApplicationController::class, 'reject'])->name('seller-applications.reject');
    Route::get('/finance', [FinanceController::class, 'index'])->name('finance.index');
    Route::get('/audit', [AuditController::class, 'index'])->name('audit.index');
});
