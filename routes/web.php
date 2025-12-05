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
});

require __DIR__.'/auth.php';
