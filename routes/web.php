<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect('/dashboard');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\InventoryItemController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\DailyBriefingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/daily', [DailyBriefingController::class, 'index'])->name('daily.index');
    Route::patch('/daily/{appointment}/remind', [DailyBriefingController::class, 'markReminded'])->name('daily.remind');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    
    // Resource Routes
    Route::resource('patients', PatientController::class);
    Route::resource('consultations', ConsultationController::class);
    Route::get('appointments/events', [AppointmentController::class, 'events'])->name('appointments.events');
    Route::resource('appointments', AppointmentController::class)->except(['show']);
    Route::resource('invoices', InvoiceController::class);
    Route::resource('inventory', InventoryItemController::class)->parameters(['inventory' => 'inventory']);
    Route::resource('staff', StaffController::class);

    Route::get('/analytics', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/analytics/export', [ReportController::class, 'exportPdf'])->name('reports.export');

    
    Route::post('/prescriptions', [PrescriptionController::class, 'store'])->name('prescriptions.store');
    Route::delete('/prescriptions/{prescription}', [PrescriptionController::class, 'destroy'])->name('prescriptions.destroy');
    Route::get('/consultations/{consultation}/prescription-pdf', [PrescriptionController::class, 'generatePdf'])->name('prescriptions.pdf');
    
    Route::get('/invoices/{invoice}/pdf', [InvoiceController::class, 'generatePdf'])->name('invoices.pdf');

    // Partial payments (installments)
    Route::post('/invoices/{invoice}/payments', [PaymentController::class, 'store'])->name('payments.store');
    Route::delete('/invoices/{invoice}/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');


    // Tests & Lab results
    Route::post('/tests', [TestController::class, 'store'])->name('tests.store');
    Route::put('/tests/{test}', [TestController::class, 'update'])->name('tests.update');
    Route::delete('/tests/{test}', [TestController::class, 'destroy'])->name('tests.destroy');
});
