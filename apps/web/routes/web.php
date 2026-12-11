<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\OrganizerController;
use App\Http\Controllers\ScannerController;
use App\Http\Controllers\SellerAccountSetupController;
use App\Http\Controllers\SellerApplicationController;
use App\Livewire\Checkout;
use Illuminate\Support\Facades\Route;

// ─── Public ──────────────────────────────────────────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/events', [HomeController::class, 'eventsIndex'])->name('events.index');
Route::get('/events/{event:slug}', [HomeController::class, 'showEvent'])->name('events.show');
Route::get('/series/{series:slug}', [HomeController::class, 'showSeries'])->name('series.show');
Route::get('/sell', [SellerApplicationController::class, 'create'])->name('seller-applications.create');
Route::post('/sell', [SellerApplicationController::class, 'store'])->name('seller-applications.store');
Route::redirect('/register', '/sell')->name('register');
Route::get('/checkout/{order:order_number}', Checkout::class)->name('checkout');
Route::get('/orders/{order:order_number}/confirmation', [HomeController::class, 'orderConfirmation'])
    ->middleware('signed')
    ->name('orders.confirmation');
Route::get('/seller-account/setup/{application}/{token}', [SellerAccountSetupController::class, 'show'])
    ->middleware('signed')
    ->name('seller-account.setup');
Route::post('/seller-account/setup/{application}/{token}', [SellerAccountSetupController::class, 'update'])
    ->middleware(['signed', 'throttle:6,1']);

// ─── Auth ─────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ─── Authenticated ────────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/my-tickets', [HomeController::class, 'myTickets'])->name('my-tickets');

    // Onboarding
    Route::get('/onboarding/attendee', [OnboardingController::class, 'showAttendee'])->name('onboarding.attendee');
    Route::post('/onboarding/attendee', [OnboardingController::class, 'saveAttendee']);
    Route::get('/onboarding/organizer', [OnboardingController::class, 'showOrganizer'])->name('onboarding.organizer');
    Route::post('/onboarding/organizer', [OnboardingController::class, 'saveOrganizer']);

    // Organiser Dashboard & Event Management
    Route::get('/organizer/dashboard', [OrganizerController::class, 'dashboard'])->name('organizer.dashboard');

    // Events
    Route::get('/organizer/events', [OrganizerController::class, 'eventsIndex'])->name('organizer.events.index');
    Route::get('/organizer/events/create', [OrganizerController::class, 'createEvent'])->name('organizer.events.create');
    Route::post('/organizer/events', [OrganizerController::class, 'storeEvent'])->name('organizer.events.store');
    Route::get('/organizer/events/{event}', [OrganizerController::class, 'showEvent'])->name('organizer.events.show');
    Route::get('/organizer/events/{event}/edit', [OrganizerController::class, 'editEvent'])->name('organizer.events.edit');
    Route::put('/organizer/events/{event}', [OrganizerController::class, 'updateEvent'])->name('organizer.events.update');
    Route::get('/organizer/events/{event}/orders', [OrganizerController::class, 'eventOrders'])->name('organizer.events.orders');
    Route::get('/organizer/events/{event}/attendees', [OrganizerController::class, 'eventAttendees'])->name('organizer.events.attendees');
    Route::get('/organizer/events/{event}/checkin', [OrganizerController::class, 'eventCheckin'])->name('organizer.events.checkin');
    Route::post('/organizer/events/{event}/checkin', [OrganizerController::class, 'processCheckin'])->name('organizer.events.checkin.scan');
    Route::post('/organizer/events/{event}/checkin/reverse/{ticket}', [OrganizerController::class, 'reverseCheckIn'])->name('organizer.events.checkin.reverse');

    // Event Staff & Scanner Access
    Route::get('/organizer/events/{event}/staff', [OrganizerController::class, 'eventStaff'])->name('organizer.events.staff');
    Route::post('/organizer/events/{event}/staff', [OrganizerController::class, 'storeStaff'])->name('organizer.events.staff.store');
    Route::post('/organizer/events/{event}/staff/{staff}/toggle', [OrganizerController::class, 'toggleStaffStatus'])->name('organizer.events.staff.toggle');
    Route::post('/organizer/events/{event}/staff/{staff}/devices/{device}/revoke', [OrganizerController::class, 'revokeStaffDevice'])->name('organizer.events.staff.device.revoke');
    Route::match(['post', 'put'], '/organizer/events/{event}/scanner-limit', [OrganizerController::class, 'updateScannerLimit'])->name('organizer.events.scanner-limit');
    Route::post('/organizer/events/{event}/staff/limit', [OrganizerController::class, 'updateScannerLimit'])->name('organizer.events.staff.limit');

    // Global Sales
    Route::get('/organizer/orders', [OrganizerController::class, 'orders'])->name('organizer.orders');
    Route::get('/organizer/attendees', [OrganizerController::class, 'attendees'])->name('organizer.attendees');
    Route::get('/organizer/checkin', [OrganizerController::class, 'checkin'])->name('organizer.checkin');

});

// ─── Event Staff Scanner Terminal (Independent Portal) ─────────────────────────
Route::get('/scanner/login', [ScannerController::class, 'loginForm'])->name('scanner.login');
Route::post('/scanner/login', [ScannerController::class, 'login'])->name('scanner.login.submit');
Route::get('/scanner', [ScannerController::class, 'terminal'])->name('scanner.terminal');
Route::post('/scanner/scan', [ScannerController::class, 'scan'])->name('scanner.scan');
Route::get('/scanner/ping', [ScannerController::class, 'ping'])->name('scanner.ping');
Route::post('/scanner/reverse/{ticket?}', [ScannerController::class, 'reverse'])->name('scanner.reverse');
Route::post('/scanner/logout', [ScannerController::class, 'logout'])->name('scanner.logout');
