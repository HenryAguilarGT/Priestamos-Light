<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
    // User Management
    Route::resource('users', \App\Http\Controllers\Admin\UserManagementController::class);
    Route::post('users/{user}/toggle-status', [\App\Http\Controllers\Admin\UserManagementController::class, 'toggleStatus'])
        ->name('users.toggle-status');

    // Customer Management  
    Route::resource('customers', \App\Http\Controllers\Admin\CustomersController::class);

    // Loan Management
    Route::resource('loans', \App\Http\Controllers\Admin\LoansController::class);
    Route::post('loans/{loan}/approve', [\App\Http\Controllers\Admin\LoansController::class, 'approve'])
        ->name('loans.approve');
    Route::post('loans/{loan}/reject', [\App\Http\Controllers\Admin\LoansController::class, 'reject'])
        ->name('loans.reject');
    Route::post('loans/{loan}/condition', [\App\Http\Controllers\Admin\LoansController::class, 'condition'])
        ->name('loans.condition');
    Route::post('loans/{loan}/release', [\App\Http\Controllers\Admin\LoansController::class, 'release'])
        ->name('loans.release');

    // Payment Management
    Route::get('payments', [\App\Http\Controllers\Admin\PaymentsController::class, 'index'])->name('payments.index');
    Route::get('payments/late', [\App\Http\Controllers\Admin\PaymentsController::class, 'latePayments'])->name('payments.late');
    Route::get('payments/{loan}', [\App\Http\Controllers\Admin\PaymentsController::class, 'show'])->name('payments.show');
    Route::post('payments/{schedule}/record', [\App\Http\Controllers\Admin\PaymentsController::class, 'recordPayment'])->name('payments.record');

    // Reports
    Route::get('reports', [\App\Http\Controllers\Admin\ReportsController::class, 'index'])->name('reports.index');
    Route::get('reports/missed-payments', [\App\Http\Controllers\Admin\ReportsController::class, 'missedPayments'])->name('reports.missed');
    Route::get('reports/performance', [\App\Http\Controllers\Admin\ReportsController::class, 'loanPerformance'])->name('reports.performance');
    Route::get('reports/revenue', [\App\Http\Controllers\Admin\ReportsController::class, 'revenue'])->name('reports.revenue');

    // Lead Management
    Route::get('leads', [\App\Http\Controllers\Admin\LeadsController::class, 'index'])->name('leads.index');
    Route::get('leads/{lead}', [\App\Http\Controllers\Admin\LeadsController::class, 'show'])->name('leads.show');
    Route::post('leads/{lead}/status', [\App\Http\Controllers\Admin\LeadsController::class, 'updateStatus'])->name('leads.status');
    Route::post('leads/{lead}/assign', [\App\Http\Controllers\Admin\LeadsController::class, 'assign'])->name('leads.assign');
    Route::post('leads/{lead}/notes', [\App\Http\Controllers\Admin\LeadsController::class, 'addNotes'])->name('leads.notes');

    // Company Settings (Super Admin Only)
    Route::middleware(['super_admin'])->group(function () {
        Route::get('company', [\App\Http\Controllers\Admin\CompanyController::class, 'edit'])->name('company.edit');
        Route::post('company', [\App\Http\Controllers\Admin\CompanyController::class, 'update'])->name('company.update');
    });
});

// Public API for lead capture
Route::post('/api/leads', [\App\Http\Controllers\Admin\LeadsController::class, 'store'])->name('api.leads.store');

require __DIR__.'/auth.php';
