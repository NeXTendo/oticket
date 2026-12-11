<?php

use App\Http\Controllers\Api\V1\Admin\AuditController as AdminAuditController;
use App\Http\Controllers\Api\V1\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Api\V1\Admin\EventController as AdminEventController;
use App\Http\Controllers\Api\V1\Admin\FinanceController as AdminFinanceController;
use App\Http\Controllers\Api\V1\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Api\V1\Admin\OrganizerController as AdminOrganizerController;
use App\Http\Controllers\Api\V1\Admin\SellerApplicationController as AdminSellerApplicationController;
use App\Http\Controllers\Api\V1\Organizer\DashboardController as OrganizerDashboardController;
use App\Http\Controllers\Api\V1\Organizer\EventController as OrganizerEventController;
use App\Http\Controllers\Api\V1\Organizer\OrderController as OrganizerOrderController;
use App\Http\Controllers\Api\V1\Organizer\SeriesController as OrganizerSeriesController;
use App\Http\Controllers\Api\V1\TokenController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::post('/auth/token', [TokenController::class, 'store'])->middleware('throttle:api-login');

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::get('/auth/me', [TokenController::class, 'show']);
        Route::delete('/auth/token', [TokenController::class, 'destroy']);

        Route::prefix('admin')
            ->middleware('admin')
            ->name('api.admin.')
            ->group(function (): void {
                Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
                Route::apiResource('events', AdminEventController::class);
                Route::get('/organizers', [AdminOrganizerController::class, 'index'])->name('organizers.index');
                Route::get('/organizers/{organizer}', [AdminOrganizerController::class, 'show'])->name('organizers.show');
                Route::patch('/organizers/{organizer}', [AdminOrganizerController::class, 'update'])->name('organizers.update');
                Route::get('/seller-applications', [AdminSellerApplicationController::class, 'index'])->name('seller-applications.index');
                Route::post('/seller-applications/{sellerApplication}/approve', [AdminSellerApplicationController::class, 'approve'])->name('seller-applications.approve');
                Route::post('/seller-applications/{sellerApplication}/resend-setup', [AdminSellerApplicationController::class, 'resendSetup'])->name('seller-applications.resend-setup');
                Route::post('/seller-applications/{sellerApplication}/reject', [AdminSellerApplicationController::class, 'reject'])->name('seller-applications.reject');
                Route::apiResource('orders', AdminOrderController::class)->only(['index', 'show']);
                Route::get('/finance/summary', AdminFinanceController::class)->name('finance.summary');
                Route::get('/audit-logs', [AdminAuditController::class, 'index'])->name('audit-logs.index');
            });

        Route::prefix('organizer')
            ->middleware('organizer')
            ->name('api.organizer.')
            ->group(function (): void {
                Route::get('/dashboard', OrganizerDashboardController::class)->name('dashboard');
                Route::apiResource('events', OrganizerEventController::class);
                Route::get('/events/{event}/attendees', [OrganizerEventController::class, 'attendees'])->name('events.attendees');
                Route::get('/events/{event}/check-ins', [OrganizerEventController::class, 'checkIns'])->name('events.check-ins');
                Route::post('/events/{event}/scan', [OrganizerEventController::class, 'scan'])->name('events.scan');
                Route::post('/events/{event}/tickets/{ticket}/reverse-check-in', [OrganizerEventController::class, 'reverseCheckIn'])->name('events.reverse-check-in');
                Route::apiResource('orders', OrganizerOrderController::class)->only(['index', 'show']);
                Route::get('/series', [OrganizerSeriesController::class, 'index'])->name('series.index');
                Route::get('/series/{series}', [OrganizerSeriesController::class, 'show'])->name('series.show');
                Route::patch('/series/{series}', [OrganizerSeriesController::class, 'update'])->name('series.update');
                Route::post('/series/{series}/dates', [OrganizerSeriesController::class, 'addDate'])->name('series.dates.store');
            });
    });
});
