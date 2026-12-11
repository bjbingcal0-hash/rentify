<?php
use App\Http\Controllers\Admin\{ActivityController, BookingController, CalendarController, CarController, CustomerController,
    DashboardController, DocumentController, ExpenseController, ExportController, ExtraController, MaintenanceController,
    PaymentController, PromoController, ReportController, StaffController};
use App\Http\Controllers\{AuthController, PublicController};
use App\Http\Middleware\{AdminOnly, AdminRole};
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/cars', [PublicController::class, 'cars'])->name('cars.index');
Route::get('/cars/{car}', [PublicController::class, 'show'])->name('cars.show');
Route::post('/cars/{car}/book', [PublicController::class, 'book'])->name('cars.book')->middleware('throttle:10,1');
Route::get('/booking/{reference}', [PublicController::class, 'confirmation'])->name('booking.done');

Route::get('/login', [AuthController::class, 'show'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Staff + admin
Route::prefix('admin')->name('admin.')->middleware(['auth', AdminOnly::class])->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('calendar', CalendarController::class)->name('calendar');
    Route::resource('cars', CarController::class)->except(['show', 'destroy']);

    Route::get('bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('bookings/{booking}', [BookingController::class, 'update'])->name('bookings.update');
    Route::post('bookings/{booking}/checkout', [BookingController::class, 'checkout'])->name('bookings.checkout');
    Route::post('bookings/{booking}/checkin', [BookingController::class, 'checkin'])->name('bookings.checkin');
    Route::get('bookings/{booking}/invoice', [BookingController::class, 'invoice'])->name('bookings.invoice');
    Route::post('bookings/{booking}/payments', [PaymentController::class, 'store'])->name('payments.store');

    Route::resource('customers', CustomerController::class)->only(['index', 'show', 'update']);
    Route::resource('maintenance', MaintenanceController::class)->only(['index', 'store', 'destroy']);
    Route::resource('documents', DocumentController::class)->only(['index', 'store', 'destroy']);
    Route::get('export/{type}', ExportController::class)->name('export');

    // Admin only
    Route::middleware(AdminRole::class)->group(function () {
        Route::delete('cars/{car}', [CarController::class, 'destroy'])->name('cars.destroy');
        Route::delete('payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');
        Route::resource('expenses', ExpenseController::class)->only(['index', 'store', 'destroy']);
        Route::get('reports', ReportController::class)->name('reports');
        Route::resource('promos', PromoController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('extras', ExtraController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::resource('staff', StaffController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::get('activity', ActivityController::class)->name('activity');
    });
});
