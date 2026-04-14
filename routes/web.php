<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\AirportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\HelpdeskController;
use App\Http\Controllers\AdminTicketController;
use App\Http\Controllers\StaffTicketController;

// ══ HELPDESK ROUTES ══
Route::middleware('auth')->group(function () {
    Route::get('/helpdesk', [HelpdeskController::class, 'index'])->name('helpdesk.index');
    Route::get('/helpdesk/create', [HelpdeskController::class, 'create'])->name('helpdesk.create');
    Route::post('/helpdesk', [HelpdeskController::class, 'store'])->name('helpdesk.store');
    Route::get('/helpdesk/{ticket}', [HelpdeskController::class, 'show'])->name('helpdesk.show');
    Route::post('/helpdesk/{ticket}/reply', [HelpdeskController::class, 'reply'])->name('helpdesk.reply');
});

// Admin Helpdesk Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::post('helpdesk/{ticket}/assign', [AdminTicketController::class, 'assign'])->name('helpdesk.assign');
    Route::post('helpdesk/{ticket}/status', [AdminTicketController::class, 'updateStatus'])->name('helpdesk.status');
    Route::post('users/{user}/role', [AdminTicketController::class, 'updateRole'])->name('users.role');
});

// Staff Helpdesk Routes
Route::prefix('staff')->name('staff.')->middleware(['auth', 'staff'])->group(function () {
    Route::post('helpdesk/{ticket}/resolve', [StaffTicketController::class, 'resolve'])->name('helpdesk.resolve');
});

Route::middleware(['auth'])->group(function () {
    Route::patch('/users/{user}/role', [\App\Http\Controllers\UserController::class, 'updateRole'])
        ->name('users.updateRole');
    Route::delete('/users/{user}', [\App\Http\Controllers\UserController::class, 'destroy'])
        ->name('users.destroy');
});

// Ticket routes
Route::middleware('auth')->group(function () {
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
});

Route::patch('/tickets/{ticket}/cancel', [TicketController::class, 'cancel'])->name('tickets.cancel');

Route::get('/users', [\App\Http\Controllers\UserController::class, 'index'])
    ->name('users.index')
    ->middleware(['auth', \Spatie\Permission\Middleware\RoleMiddleware::class.':admin']);

// Airports routes
Route::middleware('auth')->group(function () {
    Route::resource('airports', AirportController::class);
});

// ✅ FLIGHTS — Static routes PEHLE, dynamic routes BAAD MEIN (very important!)
Route::middleware('auth')->group(function () {
    Route::get('flights', [FlightController::class, 'index'])->name('flights.index');
    Route::get('flights/create', [FlightController::class, 'create'])->name('flights.create');
    Route::post('flights', [FlightController::class, 'store'])->name('flights.store');
    Route::get('flights/search', [FlightController::class, 'searchForm'])->name('flights.search');
    Route::post('flights/search', [FlightController::class, 'searchResults'])->name('flights.results');

    // Dynamic routes — sab ke baad
    Route::get('flights/{flight}/book', [FlightController::class, 'book'])->name('flights.book');
    Route::post('flights/{flight}/book', [FlightController::class, 'storeBooking'])->name('bookings.store');
});

// Home
Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';