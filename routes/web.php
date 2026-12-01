<?php

use App\Http\Controllers\AccommodationController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CleaningController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\HrController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\TrainingController;
use Illuminate\Support\Facades\Route;

// Public Website & Booking Portal
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/rooms', [PublicController::class, 'rooms'])->name('public.rooms');
Route::post('/rooms/book', [PublicController::class, 'bookRoom'])->name('public.book');
Route::get('/booking/confirmation/{reference}', [PublicController::class, 'bookingConfirmation'])->name('public.booking.confirmation');
Route::post('/inquiry', [PublicController::class, 'submitInquiry'])->name('public.inquiry');

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('throttle:15,1');
    Route::post('/demo-login', [AuthController::class, 'demoLogin'])->name('demo.login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Authenticated IOMS Portals
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'management'])
        ->middleware('role:super_admin,admin,management')
        ->name('dashboard.management');
    Route::get('/search', [DashboardController::class, 'globalSearch'])->name('search.global');
    Route::post('/notifications/read-all', [DashboardController::class, 'markNotificationsRead'])->name('notifications.read-all');

    // Accommodation & Kanban
    Route::prefix('accommodation')->name('accommodation.')->middleware('permission:accommodation.view')->group(function () {
        Route::get('/', [AccommodationController::class, 'index'])->name('index');
        Route::post('/buildings', [AccommodationController::class, 'storeBuilding'])->middleware('permission:accommodation.create')->name('buildings.store');
        Route::post('/rooms', [AccommodationController::class, 'storeRoom'])->middleware('permission:accommodation.create')->name('rooms.store');
        Route::post('/rooms/{room}/status', [AccommodationController::class, 'updateStatus'])->middleware('permission:accommodation.edit')->name('rooms.status');
    });

    // Reservations, Guests & QR Check-in
    Route::prefix('reservations')->name('reservations.')->middleware('permission:reservations.view')->group(function () {
        Route::get('/', [ReservationController::class, 'index'])->name('index');
        Route::post('/', [ReservationController::class, 'store'])->middleware('permission:reservations.create')->name('store');
        Route::get('/qr-scanner', [ReservationController::class, 'qrLookup'])->name('qr-scanner');
        Route::post('/{reservation}/check-in', [ReservationController::class, 'checkIn'])->middleware('permission:reservations.edit')->name('check-in');
        Route::post('/{reservation}/check-out', [ReservationController::class, 'checkOut'])->middleware('permission:reservations.edit')->name('check-out');
        Route::post('/{reservation}/cancel', [ReservationController::class, 'cancel'])->middleware('permission:reservations.edit')->name('cancel');
    });
    Route::get('/guests', [ReservationController::class, 'guests'])->middleware('permission:reservations.view')->name('guests.index');
    Route::post('/guests', [ReservationController::class, 'storeGuest'])->middleware('permission:reservations.create')->name('guests.store');

    // Cleaning
    Route::prefix('cleaning')->name('cleaning.')->middleware('permission:cleaning.view')->group(function () {
        Route::get('/', [CleaningController::class, 'index'])->name('index');
        Route::post('/', [CleaningController::class, 'store'])->middleware('permission:cleaning.create')->name('store');
        Route::post('/{task}/status', [CleaningController::class, 'updateStatus'])->middleware('permission:cleaning.edit')->name('status');
    });

    // HR
    Route::prefix('hr')->name('hr.')->middleware('permission:hr.view')->group(function () {
        Route::get('/', [HrController::class, 'index'])->name('index');
        Route::post('/employees', [HrController::class, 'storeEmployee'])->middleware('permission:hr.create')->name('employees.store');
        Route::get('/employees/{employee}', [HrController::class, 'showEmployee'])->name('employees.show');
        Route::post('/reviews', [HrController::class, 'storeReview'])->middleware('permission:hr.create')->name('reviews.store');
    });

    // Attendance & GPS
    Route::prefix('attendance')->name('attendance.')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->middleware('permission:attendance.view')->name('index');
        Route::post('/clock-in', [AttendanceController::class, 'clockIn'])->name('clock-in');
        Route::post('/clock-out', [AttendanceController::class, 'clockOut'])->name('clock-out');
        Route::post('/locations', [AttendanceController::class, 'storeLocation'])->middleware('permission:attendance.manage')->name('locations.store');
    });

    // Leave & Holidays
    Route::prefix('leave')->name('leave.')->group(function () {
        Route::get('/', [LeaveController::class, 'index'])->middleware('permission:leave.view')->name('index');
        Route::post('/request', [LeaveController::class, 'store'])->name('store');
        Route::post('/{leave}/approve', [LeaveController::class, 'approve'])->middleware('permission:leave.approve')->name('approve');
        Route::post('/{leave}/reject', [LeaveController::class, 'reject'])->middleware('permission:leave.approve')->name('reject');
        Route::post('/holidays', [LeaveController::class, 'storeHoliday'])->middleware('permission:leave.manage')->name('holidays.store');
    });

    // Payroll & Loans
    Route::prefix('payroll')->name('payroll.')->group(function () {
        Route::get('/', [PayrollController::class, 'index'])->middleware('permission:payroll.view')->name('index');
        Route::post('/periods', [PayrollController::class, 'storePeriod'])->middleware('permission:payroll.create')->name('periods.store');
        Route::get('/payslip/{record}', [PayrollController::class, 'payslip'])->name('payslip');
        Route::post('/loans', [PayrollController::class, 'storeLoan'])->middleware('permission:loans.create')->name('loans.store');
    });

    // Training, Facilities & Events
    Route::prefix('training')->name('training.')->middleware('permission:training.view')->group(function () {
        Route::get('/', [TrainingController::class, 'index'])->name('index');
        Route::post('/', [TrainingController::class, 'store'])->middleware('permission:training.create')->name('store');
        Route::post('/{program}/participants', [TrainingController::class, 'addParticipant'])->middleware('permission:training.edit')->name('participants.store');
    });

    Route::prefix('facilities')->name('facilities.')->middleware('permission:facilities.view')->group(function () {
        Route::get('/', [FacilityController::class, 'index'])->name('index');
        Route::post('/bookings', [FacilityController::class, 'storeBooking'])->middleware('permission:facilities.create')->name('bookings.store');
    });

    Route::prefix('events')->name('events.')->middleware('permission:events.view')->group(function () {
        Route::get('/', [EventController::class, 'index'])->name('index');
        Route::post('/', [EventController::class, 'store'])->middleware('permission:events.create')->name('store');
    });

    // Assets & QR Tracking
    Route::prefix('assets')->name('assets.')->middleware('permission:assets.view')->group(function () {
        Route::get('/', [AssetController::class, 'index'])->name('index');
        Route::post('/', [AssetController::class, 'store'])->middleware('permission:assets.create')->name('store');
        Route::get('/qr-scanner', [AssetController::class, 'qrLookup'])->name('qr-scanner');
        Route::post('/{asset}/movement', [AssetController::class, 'recordMovement'])->middleware('permission:assets.edit')->name('movement');
    });

    // Finance
    Route::prefix('finance')->name('finance.')->middleware('permission:finance.view')->group(function () {
        Route::get('/', [FinanceController::class, 'index'])->name('index');
        Route::post('/quotations', [FinanceController::class, 'storeQuotation'])->middleware('permission:finance.create')->name('quotations.store');
        Route::post('/quotations/{quotation}/convert', [FinanceController::class, 'convertToInvoice'])->middleware('permission:finance.approve')->name('quotations.convert');
        Route::get('/quotations/{quotation}/print', [FinanceController::class, 'printQuotation'])->name('quotations.print');
        Route::post('/payments', [FinanceController::class, 'recordPayment'])->middleware('permission:finance.create')->name('payments.store');
        Route::get('/invoices/{invoice}/print', [FinanceController::class, 'printInvoice'])->name('invoices.print');
    });

    // Leads, Documents, Messages & Reports
    Route::prefix('leads')->name('leads.')->middleware('permission:leads.view')->group(function () {
        Route::get('/', [LeadController::class, 'index'])->name('index');
        Route::post('/', [LeadController::class, 'store'])->middleware('permission:leads.create')->name('store');
        Route::post('/{lead}/status', [LeadController::class, 'updateStatus'])->middleware('permission:leads.edit')->name('status');
    });

    Route::prefix('documents')->name('documents.')->group(function () {
        Route::get('/', [DocumentController::class, 'index'])->name('index');
        Route::post('/', [DocumentController::class, 'store'])->name('store');
        Route::get('/{document}/download', [DocumentController::class, 'download'])->name('download');
    });

    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/', [MessageController::class, 'index'])->name('index');
        Route::post('/', [MessageController::class, 'storeConversation'])->name('store');
        Route::post('/{conversation}/reply', [MessageController::class, 'reply'])->name('reply');
    });

    Route::prefix('reports')->name('reports.')->middleware('permission:reports.view')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/export-csv', [ReportController::class, 'exportCsv'])->name('export-csv');
    });

    // Employee & Guest Portals
    Route::get('/employee-portal', [PortalController::class, 'employeePortal'])->name('employee-portal.index');
    Route::get('/guest-portal', [PortalController::class, 'guestPortal'])->name('guest-portal.index');
    Route::post('/guest-portal/pay-demo/{reservation}', [PortalController::class, 'guestPayDemo'])->name('guest-portal.pay-demo');

    // Admin, RBAC, Security & CMS
    Route::prefix('admin')->name('admin.')->middleware('permission:users.view')->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::post('/users', [AdminController::class, 'storeUser'])->middleware('permission:users.create')->name('users.store');
        Route::post('/cms/{content}', [AdminController::class, 'updateCms'])->middleware('permission:cms.edit')->name('cms.update');
    });
});
